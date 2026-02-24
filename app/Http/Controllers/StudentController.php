<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Student;
use App\Services\ZkTecoService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected ZkTecoService $zkService;

    public function __construct(ZkTecoService $zkService)
    {
        $this->zkService = $zkService;
    }

    public function index(Request $request)
    {
        $data = Student::with(['schoolClass', 'section']);

        if ($request->name) {
            $data->where('full_name', 'like', "%{$request->name}%");
        }

        if ($request->student_id) {
            $data->where('student_id', 'like', "%{$request->student_id}%");
        }

        if ($request->student_no) {
            $data->where('student_no', 'like', "%{$request->student_no}%");
        }

        if ($request->class_id) {
            $data->where('class_id', $request->class_id);
        }

        if ($request->section_id) {
            $data->where('section_id', $request->section_id);
        }

        if ($request->roll) {
            $data->where('roll', $request->roll);
        }

        $students = $data->latest('id')->paginate(50);
        return view('student.student_list', compact('students'));
    }

    public function sync()
    {
        \Illuminate\Support\Facades\Artisan::queue('sync-student');
        return redirect()->back()->with(successMessage('success', 'Student sync started in background.'));
    }

    public function pushToDevice()
    {
        \App\Jobs\SyncStudentsToDeviceJob::dispatch();
        return redirect()->back()->with(successMessage('success', 'Pushing students to device started in background.'));
    }

    public function import()
    {
        return view('student.import');
    }

    public function downloadDemoCsv()
    {
        $headers = [
            'student_id', 'full_name', 'nick_name', 'class', 'section',
            'roll', 'father_name', 'mother_name', 'father_mobile',
            'mother_mobile', 'nationality', 'religion', 'gender'
        ];

        $demoData = [
            ['10001', 'Md. Rahim Uddin', 'Rahim', '6', 'A', '01', 'Md. Karim Uddin', 'Fatema Begum', '01712345678', '01812345678', 'Bangladeshi', 'Islam', 'Male'],
            ['10002', 'Fatema Akter', 'Fatema', '7', 'B', '05', 'Md. Jalal Uddin', 'Rahima Khatun', '01912345678', '01612345678', 'Bangladeshi', 'Islam', 'Female'],
        ];

        $callback = function () use ($headers, $demoData) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);
            foreach ($demoData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students_demo_import.csv"',
        ]);
    }

    public function upload(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:xls,xlsx,csv|max:2048'
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\StudentsImport, $request->file('file'));
            return redirect()->route('students.index')->with(successMessage('success', 'Students imported successfully.'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Error importing file: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'student_id' => 'required|unique:students,student_id',
            'full_name' => 'required|string|max:255',
            'nick_name' => 'nullable|string|max:255',
            'class_id' => 'nullable|exists:classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'roll' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'father_mobile' => 'nullable|string|max:255',
            'mother_mobile' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
        ]);

        $student = new Student();
        $student->student_no = Student::getStudentNo(); // Auto Generate
        $student->student_id = $request->student_id;
        $student->full_name = $request->full_name;
        $student->nick_name = $request->nick_name;
        $student->class_id = $request->class_id;
        $student->section_id = $request->section_id;
        $student->roll = $request->roll;
        $student->father_name = $request->father_name;
        $student->mother_name = $request->mother_name;
        $student->father_mobile = $request->father_mobile;
        $student->mother_mobile = $request->mother_mobile;
        $student->nationality = $request->nationality;
        $student->religion = $request->religion;
        $student->gender = $request->gender;
        $student->save();

        return redirect()->route('students.index')->with(successMessage());
    }

    public function show($student_no)
    {
        $student = Student::where('student_no', $student_no)->firstOrFail();
        return view('student.show', compact('student'));
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        foreach (Device::active()->get() as $device) {
            $zk = $this->zkService->connect($device);
            if (!$zk) {
                continue;
            }

            //$userId = $student->student_no;
            //$uid = $this->zkService->findUidByUserId($zk, $userId);
            $uid = $student->student_no;
            if ($uid !== null) {
                $this->zkService->deleteUser($zk, $uid);
            }
            $this->zkService->disconnect($zk);
        }
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with(deleteMessage());
    }
}
