<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\Device;
use App\Services\ZkTecoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    protected ZkTecoService $zkService;

    public function __construct(ZkTecoService $zkService)
    {
        $this->zkService = $zkService;
    }

    public function index()
    {
        $devices = Device::latest()->paginate(20);
        return view('configuration.device_list', compact('devices'));
    }

    public function create()
    {
        $route = route('devices.store');
        return view('configuration.device_add_edit', compact('route'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('devices')
                    ->whereNull('deleted_at'),
            ],
            'serial_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices')->whereNull('deleted_at'),
            ],
            'ip_address' => [
                'required',
                'string',
                'max:100',
                Rule::unique('devices')
                    ->whereNull('deleted_at'),
            ],
            'device_port' => 'required|numeric|between:1,65535',
            'comm_key' => 'required|numeric|between:0,65535',
            'status' => 'required|in:active,inactive',
            'device_for' => 'required|in:student_teacher,student,teacher'
        ]);

        $device = new Device();
        $device->name = $request->name;
        $device->slug = Str::slug($request->name);
        $device->serial_no = $request->serial_no;
        $device->ip_address = $request->ip_address;
        $device->device_port = $request->device_port;
        $device->comm_key = $request->comm_key;
        $device->device_for = $request->device_for;
        $device->status = $request->status;
        $device->created_by = Auth::id();
        $device->save();

        return redirect()->route('devices.index')->with(successMessage());
    }

    public function edit($slug)
    {
        $device = Device::whereSlug($slug)->first();
        $route = route('devices.update', $device->id);
        return view('configuration.device_add_edit', compact('device', 'route'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('devices')->whereNull('deleted_at')->ignore($id),
            ],
            'serial_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices')
                    ->whereNull('deleted_at')
                    ->ignore($id),
            ],
            'ip_address' => [
                'required',
                'string',
                'max:100',
                Rule::unique('devices')
                    ->whereNull('deleted_at')
                    ->ignore($id),
            ],
            'device_port' => 'required|numeric|between:1,65535',
            'comm_key' => 'required|numeric|between:0,65535',
            'status' => 'required|in:active,inactive',
            'device_for' => 'required|in:student_teacher,student,teacher'
        ]);

        $device = Device::findOrFail($id);
        $device->name = $request->name;
        $device->slug = Str::slug($request->name);
        $device->serial_no = $request->serial_no;
        $device->ip_address = $request->ip_address;
        $device->device_port = $request->device_port;
        $device->comm_key = $request->comm_key;
        $device->device_for = $request->device_for;
        $device->status = $request->status;
        $device->updated_by = Auth::id();
        $device->save();

        return redirect()->route('devices.index')->with(infoMessage());
    }

    public function destroy($id)
    {
        $device = Device::findOrFail($id);
        $device->deleted_by = Auth::id();
        $device->save();
        $device->delete();
        return redirect()->route('devices.index')->with(deleteMessage());
    }

    public function removeUsers($id): \Illuminate\Http\RedirectResponse
    {
        $device = Device::findOrFail($id);
        $zk = $this->zkService->connect($device);
        if (!$zk) {
            return redirect()->back()->with(warningMessage("Invalid device connection!"));
        }
        $zk->clearUsers();
        return redirect()->route('devices.index')->with(successMessage("All users removed form device successfully"));
    }

    public function show($id)
    {
        $device = Device::findOrFail($id);
        return view('configuration.device_show', compact('device'));
    }

    public function testConnection($id)
    {
        try {
            $device = Device::findOrFail($id);

            if (empty(trim($device->ip_address))) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'IP address is not configured for this device.'
                ]);
            }

            $zk = $this->zkService->connect($device);

            if ($zk) {
                $deviceName = $zk->deviceName() ?: $device->name;
                $serialNumber = $zk->serialNumber() ?: 'N/A';
                $this->zkService->disconnect($zk);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Device connected successfully!',
                    'device_name' => $deviceName,
                    'serial_number' => $serialNumber,
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => "Connection failed! Could not reach device at {$device->ip_address}:{$device->device_port}. Please check: (1) Device is powered on, (2) IP address is correct, (3) Device is on the same network, (4) Port is correct."
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Connection error: ' . $e->getMessage()
            ]);
        }
    }

    public function deviceUsers($id)
    {
        try {
            $device = Device::findOrFail($id);
            $zk = $this->zkService->connect($device);

            if (!$zk) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Could not connect to device \"{$device->name}\" at {$device->ip_address}:{$device->device_port}."
                ]);
            }

            $users = $this->zkService->getUsers($zk);
            $this->zkService->disconnect($zk);

            $roleMap = [0 => 'User', 14 => 'Admin'];

            $formattedUsers = collect($users)->map(function ($user) use ($roleMap) {
                return [
                    'uid'    => $user['uid'] ?? '',
                    'userid' => $user['userid'] ?? '',
                    'name'   => $user['name'] ?? '',
                    'role'   => $roleMap[$user['role'] ?? 0] ?? 'User',
                    'cardno' => $user['cardno'] ?? '',
                ];
            })->values()->toArray();

            return response()->json([
                'status'      => 'success',
                'device_name' => $device->name,
                'total'       => count($formattedUsers),
                'users'       => $formattedUsers,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error fetching users: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Sync attendance from device(s) — AJAX
     */
    public function syncAttendance(Request $request)
    {
        $request->validate([
            'sync_date'   => 'required|date',
            'device_id'   => 'nullable|string', // 'all' or device id
        ]);

        try {
            $syncDate = Carbon::parse($request->sync_date)->toDateString();
            $deviceId = $request->device_id;

            // Get devices
            if ($deviceId && $deviceId !== 'all') {
                $devices = Device::where('id', $deviceId)->where('status', 'active')->get();
            } else {
                $devices = Device::where('status', 'active')->get();
            }

            if ($devices->isEmpty()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'No active device(s) found.'
                ]);
            }

            $totalSynced = 0;
            $failedDevices = [];

            foreach ($devices as $device) {
                $zk = $this->zkService->connect($device);
                if (!$zk) {
                    $failedDevices[] = $device->name;
                    continue;
                }

                $logs = $this->zkService->getAttendance($zk);
                $filteredLogs = $this->zkService->filterAttendance($logs, $syncDate, $syncDate);

                foreach ($filteredLogs as $log) {
                    $punchTime = Carbon::parse($log['timestamp']);
                    $created = AttendanceLog::firstOrCreate(
                        [
                            'employee_id'  => $log['id'],
                            'device_id'    => $device->id,
                            'punch_time'   => $punchTime->format('Y-m-d H:i:s'),
                        ],
                        [
                            'device_serial' => $device->serial_no,
                            'type'          => $this->mapPunchType($log['type'] ?? null),
                        ]
                    );
                    if ($created->wasRecentlyCreated) {
                        $totalSynced++;
                    }
                }

                $this->zkService->disconnect($zk);
            }

            $message = "Attendance synced successfully! {$totalSynced} new record(s) added for {$syncDate}.";
            if (!empty($failedDevices)) {
                $message .= ' Failed to connect: ' . implode(', ', $failedDevices) . '.';
            }

            return response()->json([
                'status'  => 'success',
                'message' => $message,
                'synced'  => $totalSynced,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Sync error: ' . $e->getMessage()
            ]);
        }
    }

    protected function mapPunchType($type): string
    {
        switch ((int) $type) {
            case 0:  return 'IN';
            case 1:  return 'OUT';
            default: return 'UNKNOWN';
        }
    }
}
