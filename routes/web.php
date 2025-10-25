<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SeniorHighController;
use App\Http\Controllers\SuperAdmin\ResearchDefenseController;
use App\Http\Controllers\SuperAdmin\ArchiveController;
use App\Http\Controllers\PublishedResearchController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Auth\TwoFactorController;




Route::get( '/', function ()  {
    return redirect( 'login');

 });

 
Route::get('/dashboard', function () {
    $user = Auth::user();

    return match ($user->role) { 
        'super_admin' => redirect()->route('super_admin.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'depthead' => redirect()->route('depthead.dashboard'),
        'coordinator' => redirect()->route('coordinator.dashboard'),
        'senior_high' => redirect()->route('senior_high.dashboard'),
        'college' => redirect()->route('college.dashboard'),
         'teacher' => redirect()->route('teacher.dashboard'),
        default => abort(403, 'Unauthorized'),
    }; 
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['web'])->group(function () {
Route::get('/super_admin/role', [RoleController::class, 'index'])->name('super_admin.role');
Route::post('/super_admin/role', [RoleController::class, 'store'])->name('role.store');
Route::put('/super_admin/role/{user}', [RoleController::class, 'update'])->name('role.update');
Route::delete('/super_admin/role/{id}', [RoleController::class, 'destroy'])->name('role.destroy');
});


Route::prefix('super_admin')->name('super_admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/archive-user/{id}', [UserController::class, 'archive'])->name('user.archive');
    Route::put('/restore-user/{id}', [UserController::class, 'restore'])->name('user.restore');

});
Route::prefix('super_admin')->name('super_admin.')->group(function () {
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive');

    Route::put('/restore-user/{id}', [ArchiveController::class, 'restoreUser'])->name('archive.restoreUser');
    Route::put('/restore-defense/{id}', [ArchiveController::class, 'restoreDefense'])->name('archive.restoreDefense');
}); 
Route::view('/staff/dashboard','staff.dashboard')->name('staff.dashboard');
Route::view('/depthead/dashboard','depthead.dashboard')->name('depthead.dashboard');
Route::view('/coordinator/dashboard','staff.dashboard')->name('coordinator.dashboard');
Route::view('/senior_high/dashboard','senior_high.dashboard')->name('senior_high.dashboard');
Route::view('/college/dashboard','college.dashboard')->name('college.dashboard');
Route::view('/teacher/dashboard','teacher.dashboard')->name('teacher.dashboard');

// =======Announcment Module==============
Route::middleware(['auth'])->group(function () {
    Route::get('super_admin/announcement', [AnnouncementController::class, 'index'])->name('super_admin.announcement'); // <-- ito dapat ang main route
    Route::post('super_admin/announcement', [AnnouncementController::class, 'store'])->name('super_admin.announcement.store');
    Route::put('super_admin/announcement/{announcement}', [AnnouncementController::class, 'update'])->name('super_admin.announcement.update');
    Route::delete('super_admin/announcement/{announcement}', [AnnouncementController::class, 'destroy'])->name('super_admin.announcement.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});
// ======= Super Admin Dashboard ==============
Route::get('super_admin/dashboard', [SuperAdminController::class, 'index'])->middleware(['auth'])
    ->name('super_admin.dashboard'); 

// ========  Senior High Clearance  ================
Route::get('/super_admin/senior_highclearance', [SuperAdminController::class, 'senior_highclearance'])
    ->name('super_admin.senior_highclearance');
Route::post('/super_admin/senior_highclearance', [SuperAdminController::class, 'clearancestore'])
    ->name('super_admin.senior_highclearance.store');


// ======== Super Admin College Clearance ==========
Route::get('/super_admin/collegeclearance', [SuperAdminController::class, 'collegeclearance'])
    ->name('super_admin.collegeclearance');
Route::post('/super_admin/collegeclearance', [SuperAdminController::class, 'clearancestore'])
    ->name('super_admin.collegeclearance.store');

// =========== Super Admin Senior high Appointment =========

Route::prefix('super_admin')->name('super_admin.')->group(function() {
    Route::get('seniorhighappointment', [AppointmentController::class, 'seniorhighappointment'])->name('seniorhighappointment');
    Route::put('seniorhighappointment/{defense}', [AppointmentController::class, 'seniorhighupdate'])->name('seniorhighappointment.update');
    Route::delete('seniorhighappointment/{defense}', [AppointmentController::class, 'seniorhighdestroy'])->name('seniorhighappointment.destroy');
});
Route::prefix('super_admin')->name('super_admin.')->group(function() {
    Route::get('appointment', [AppointmentController::class, 'indexcollege'])->name('appointment');
    Route::put('appointment/{id}', [AppointmentController::class, 'update'])->name('appointment.update');
    Route::delete('appointment/{id}', [AppointmentController::class, 'destroy'])->name('appointment.destroy');
    
    // ✅ Restore route for unarchiving
    Route::put('archive/restoreDefense/{id}', [AppointmentController::class, 'restoreDefense'])->name('archive.restoreDefense');
});


// ======= Research  Approved=========
Route::prefix('super_admin')->middleware(['auth'])->group(function () {
    Route::get('approve_module', [PublishedResearchController::class,'index'])->name('super_admin.approve_module');
    Route::post('approve_module', [PublishedResearchController::class,'store'])->name('super_admin.approve_module.store');
});
// ========== Super Admin Publish Repository =-============
Route::prefix('super_admin')->name('super_admin.')->group(function() {
    Route::get('publish_repository', [PublishedResearchController::class,'repository'])->name('publish_repository');
    Route::get('research/{id}', [PublishedResearchController::class,'show'])
    ->name('research.show');
});

// ======== Payment Super Admin ========== 

Route::prefix('super_admin')->name('super_admin.')->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments');                 // super_admin.payments
    Route::put('/payments/{id}/verify', [PaymentController::class, 'verify'])->name('payment.verify'); // super_admin.payment.verify
    Route::put('/payments/{id}/reject', [PaymentController::class, 'reject'])->name('payment.reject'); // super_admin.payment.reject
});

Route::prefix('super_admin')->group(function () {
    Route::get('/student', [RoleController::class, 'student'])->name('super_admin.student');
    Route::delete('/student/{id}', [RoleController::class, 'studentdestroy']);
});
// ======Admin Dashboard=======
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/senior_high', [AdminController::class, 'index'])->name('admin.senior_high');
Route::post('/admin/senior_high', [AdminController::class, 'senior_high_store'])->name('admin.senior_high_store');

//============Admin College Users
Route::get('/admin/college', [AdminController::class, 'college'])->name('admin.college');
Route::post('/admin/college', [AdminController::class, 'store'])->name('admin.store');

// ======= Admin College Clearance ======
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('collegeclearance', [AdminController::class, 'collegeclearance'])->name('collegeclearance');
    Route::post('collegeclearance', [AdminController::class, 'clearancestore'])->name('collegeclearance.store');
});
Route::get('/admin/seniorhighclearance', [AdminController::class, 'seniorhighclearance'])
    ->name('admin.seniorhighclearance');
Route::post('/admin/seniorhighclearance', [AdminController::class, 'clearancestore'])
    ->name('admin.seniorhighclearance.store');


    // ====== Admin Announcement======
Route::middleware(['auth'])->group(function () {
    Route::get('admin/announcement', [AnnouncementController::class, 'admin'])->name('admin.announcement');
    Route::post('admin/announcement', [AnnouncementController::class, 'adminstore'])->name('admin.announcement.adminstore');
    Route::put('admin/announcement/{announcement}', [AnnouncementController::class, 'adminupdate'])->name('admin.announcement.adminupdate');
    Route::delete('admin/announcement/{announcement}', [AnnouncementController::class, 'admindestroy'])->name('admin.announcement.admindestroy');
}); 
// ======ADMIN COLLEGE APPOINTMENT=======
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('collegeappointment', [AdminController::class, 'collegeappointment'])->name('collegeappointment');
    Route::put('collegeappointment/{id}', [AdminController::class, 'updateappointment'])->name('collegeappointment.update');
    Route::delete('collegeappointment/{id}', [AdminController::class, 'destroyappointment'])->name('collegeappointment.destroy');
});
//===== ADMIN SENIOR HIGH APPOINTMENT=-======
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('seniorhighappointment', [AdminController::class, 'seniorhighappointment'])->name('seniorhighappointment');
    Route::put('seniorhighappointment/{defense}', [AdminController::class, 'appointmentupdate'])->name('seniorhighappointment.update');
    Route::delete('seniorhighappointment/{defense}', [AdminController::class, 'appointmenthdestroy'])->name('seniorhighappointment.destroy');
});
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('publishrepository', [PublishedResearchController::class, 'adminrepository'])->name('publishrepository');
    Route::get('research/{id}', [PublishedResearchController::class, 'adminshow'])
    ->name('research.show');
});
// admin teacher users 
Route::get('/admin/teacher', [AdminController::class, 'teacher'])->name('admin.teacher');
Route::put('/admin/teacher/{user}', [AdminController::class, 'teacher_update'])->name('admin.teacher_update');
Route::delete('/admin/teacher/{id}', [AdminController::class, 'teacher_destroy'])->name('admin.teacher_destroy');
Route::post('/admin/teacher', [AdminController::class, 'teacher_store'])->name('admin.teacher_store');

// === Admin Payment ===
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/payment', [PaymentController::class, 'admin'])->name('payment');                 // super_admin.payments
    Route::put('/payment/{id}/verify', [PaymentController::class, 'adminverify'])->name('payment.verify'); // super_admin.payment.verify
    Route::put('/payment/{id}/reject', [PaymentController::class, 'adminreject'])->name('payment.reject'); // super_admin.payment.reject
});

// ======College  Dashboard========
Route::get('/college/dashboard', [CollegeController::class, 'dashboard'])
    ->name('college.dashboard');

// ====== Payments=====
Route::get('/college/payment', function () {
    return view('college.payment');
})->name('college.payment');
Route::post('college/payments', [CollegeController::class, 'store'])->name('college.payments.store');


// Student Publish Repository
Route::prefix('college')->name('college.')->group(function() {
    Route::get('publish', [CollegeController::class,'publish'])->name('publish');
    Route::get('research/{id}', [CollegeController::class,'show'])
    ->name('research.show');
});
// ======= STAFF DASHBOARD=======
Route::get('staff/dashboard', [StaffController::class, 'index'])->middleware(['auth'])
    ->name('staff.dashboard'); 

// =====Staff Senior High=====
Route::middleware(['auth'])->group(function () {
   Route::get('/staff/seniorhigh', [StaffController::class, 'seniorhigh'])->name('staff.seniorhigh');
Route::post('/staff/seniorhigh', [StaffController::class, 'store'])->name('staff.store');
});

// ======= Staff College ============
Route::middleware(['auth'])->group(function () {
   Route::get('/staff/college', [StaffController::class, 'college'])->name('staff.college');
Route::post('/staff/college', [StaffController::class, 'storestaff'])->name('staff.store');
});

// ======= Staff Announcement ========
Route::middleware(['auth'])->group(function () {
    Route::get('staff/announcement', [AnnouncementController::class, 'staffindex'])->name('staff.announcement');
    Route::post('staff/announcement', [AnnouncementController::class, 'staffstore'])->name('staff.announcement.staffstore');
    Route::put('staff/announcement/{announcement}', [AnnouncementController::class, 'staffupdate'])->name('staff.announcement.staffupdate');
    Route::delete('staff/announcement/{announcement}', [AnnouncementController::class, 'staffdestroy'])->name('staff.announcement.staffdestroy');
}); 

// ===== Coordinator Dashboard ======
Route::get('coordinator/dashboard', [CoordinatorController::class, 'index'])->middleware(['auth'])
    ->name('coordinator.dashboard'); 

// Coordinator College User
Route::get('/coordinator/college', [CoordinatorController::class, 'college'])->name('coordinator.college');
Route::post('/coordinator/college', [CoordinatorController::class, 'store'])->name('coordinator.store');

// Coordinator Senior High User
Route::get('/coordinator/seniorhigh', [CoordinatorController::class, 'seniorhigh'])->name('coordinator.seniorhigh');
Route::post('/coordinator/seniorhigh', [CoordinatorController::class, 'store'])->name('coordinator.store');

// =====ACCOUNT DETAILS=====

Route::prefix('college')->name('college.')->middleware('auth')->group(function() {
    Route::get('account', [CollegeController::class, 'account'])->name('account');
    Route::get('account/edit', [CollegeController::class, 'editAccount'])->name('account.edit');
    Route::put('account', [CollegeController::class, 'updateAccount'])->name('account.update');
});

// Two Factor Authentication
Route::post('/two-factor/verify', [TwoFactorController::class, 'store'])->name('two-factor.verify');
Route::post('/two-factor/resend', [TwoFactorController::class, 'resend'])->name('two-factor.resend');
require __DIR__.'/auth.php';