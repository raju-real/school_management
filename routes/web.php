<?php

use App\Http\Controllers\AdminLogin;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceActivityController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'auth.admin_login')->name('home');
//Route::post('admin-login', AdminLogin::class)->middleware('throttle:5,1')->name('admin-login');
Route::post('admin-login', AdminLogin::class)->name('admin-login');
Route::view('permission-denied', 'permission_denied')->name('permission-denied');

Route::middleware('auth')->group(function () {
    // ===================================================================
    // ONLY FOR ADMIN ROUTES
    // ===================================================================
    // Dashboard
    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'dashboard')->name('dashboard');
    });
    // Profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'profile')->name('profile');
        Route::put('update-profile', 'updateProfile')->name('update-profile');
    });
    // Devices
    Route::resource('devices', DeviceController::class);
    Route::controller(DeviceController::class)->group(function () {
        Route::delete('remove-users/{device_id}', 'removeUsers')->name('devices.remove-users');
        Route::get('test-connection/{device_id}', 'testConnection')->name('devices.test-connection');
    });
    // Manage Student
    Route::get('students/sync', [StudentController::class, 'sync'])->name('students.sync');
    Route::get('students/push-to-device', [StudentController::class, 'pushToDevice'])->name('students.push-to-device');
    Route::get('students/import', [StudentController::class, 'import'])->name('students.import');
    Route::post('students/upload', [StudentController::class, 'upload'])->name('students.upload');
    Route::resource('students', StudentController::class);
    // Manage Teacher
    Route::get('teachers/push-to-device', [TeacherController::class, 'pushToDevice'])->name('teachers.push-to-device');
    Route::resource('teachers', TeacherController::class);
    // Attendance manage
    Route::controller(AttendanceController::class)->group(function () {
        Route::get('present-logs', 'presentLogs')->name('present-logs');
        Route::get('attendance-summery', 'attendanceSummery')->name('attendance-summery');
        // Report
        Route::get('month-wise-present-report', 'monthWisePresentReport')->name('month-wise-present-report');
        Route::get('month-wise-user-summery', 'monthWiseUserSummery')->name('month-wise-user-summery');
        Route::get('track-attendance-location', 'trackLocation')->name('track-attendance-location');
    });
    // Device Activity controller
    Route::controller(DeviceActivityController::class)->group(function () {
        Route::view('/commands/activities', 'configuration.device_activities')->name('commands.activities');
        Route::post('/commands/sync-users', 'syncUsers')->name('commands.sync.users'); // USERS
        Route::post('/commands/sync-attendance', 'syncAttendance')->name('commands.sync.attendance'); // ATTENDANCE
        Route::post('/commands/clear-attendance', 'clearAttendance')->name('commands.clear.attendance'); // CLEAR ATTENDANCE
        Route::post('/commands/delete-user', 'deleteUserFromDevice')->name('commands.delete.user'); // DELETE USER FROM DEVICE
    });
    // Settings
    Route::controller(SettingController::class)->group(function () {
        Route::get('site-settings', 'siteSettings')->name('site-settings');
        Route::put('update-site-settings', 'updateSiteSettings')->name('update-site-settings');
        Route::get('fee-settings', 'feeSettings')->name('fee-settings');
        Route::put('update-fee-settings', 'updateFeeSettings')->name('update-fee-settings');
    });

    // Gateway Settings
    Route::controller(\App\Http\Controllers\PaymentGatewayController::class)->group(function () {
        Route::get('gateway-settings', 'index')->name('gateway-settings');
        Route::put('gateway-settings', 'update')->name('gateway-settings.update');
    });

    // Fee Lots
    Route::resource('fee-lots', \App\Http\Controllers\FeeLotController::class);

    // Payments
    Route::controller(\App\Http\Controllers\PaymentController::class)->prefix('payment')->group(function () {
        Route::get('initiate/{id}', 'initiate')->name('payment.initiate');
        Route::post('success', 'success')->name('payment.success');
        Route::post('fail', 'fail')->name('payment.fail');
        Route::post('cancel', 'cancel')->name('payment.cancel');
        Route::post('ipn', 'ipn')->name('payment.ipn');
        Route::get('transaction/{transactionId}', 'transactionDetails')->name('payment.transaction.details');
        Route::post('transaction/{transactionId}/refund', 'refund')->name('payment.transaction.refund');
    });

    // Logout
    
    // ===================================================================
    // SCHOOL MANAGEMENT ROUTES
    // ===================================================================
    // Configuration (Classes, Sections, Subjects)
    Route::resource('classes', \App\Http\Controllers\SchoolClassController::class);
    Route::resource('sections', \App\Http\Controllers\SectionController::class);
    Route::resource('subjects', \App\Http\Controllers\SubjectController::class);
    
    // Ajax Endpoints
    Route::get('get-sections/{class_id}', function($class_id) {
        return response()->json(\App\Models\Section::where('class_id', $class_id)->orderBy('name')->get());
    })->name('get-sections');

    // Fee Management
    Route::controller(\App\Http\Controllers\FeeController::class)->prefix('fees')->name('fees.')->group(function () {
        // Fee Types
        Route::get('types', 'typeIndex')->name('types.index');
        Route::post('types', 'typeStore')->name('types.store');
        Route::put('types/{feeType}', 'typeUpdate')->name('types.update');
        Route::delete('types/{feeType}', 'typeDestroy')->name('types.destroy');
        // Collection
        Route::get('collect', 'collectIndex')->name('collect.index');
        Route::post('collect', 'collectStore')->name('collect.store');
        // Report
        Route::get('report', 'reportIndex')->name('report.index');
    });

    // Exam Management
    Route::controller(\App\Http\Controllers\ExamController::class)->prefix('exams')->name('exams.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('{exam}/edit', 'edit')->name('edit');
        Route::put('{exam}', 'update')->name('update');
        Route::delete('{exam}', 'destroy')->name('destroy');
        
        // Form Fill Up Flow
        Route::get('form-fillup', 'formFillUpIndex')->name('form-fillup.index');
        Route::post('form-fillup/fetch', 'formFillUpFetch')->name('form-fillup.fetch'); // Action to load the form fill up table
        Route::post('form-fillup', 'formFillUpStore')->name('form-fillup.store');
        
        // Admit Card Flow
        Route::get('admit-card', 'admitCardIndex')->name('admit-card.index');
        Route::post('admit-card/generate', 'generateAdmitCards')->name('admit-card.generate');
        
        // Attendance Sheet Flow
        Route::get('attendance-sheet', 'attendanceSheetIndex')->name('attendance-sheet.index');
        Route::post('attendance-sheet/generate', 'generateAttendanceSheet')->name('attendance-sheet.generate');
        
        // Collect Fee Flow
        Route::get('collect-fee', 'collectFeeIndex')->name('collect-fee.index');
        Route::post('collect-fee/pay', 'collectFeePay')->name('collect-fee.pay');
        
        // Form Fill Up Report
        Route::get('form-fillup-report', 'formFillUpReportIndex')->name('form-fillup-report.index');
        Route::post('form-fillup-report/fetch', 'formFillUpReportFetch')->name('form-fillup-report.fetch');
    });

});

// Logout
Route::get('logout', function () {
    Auth::logout();
    Session::reflash();
    return redirect()->route('home');
})->name('logout');
