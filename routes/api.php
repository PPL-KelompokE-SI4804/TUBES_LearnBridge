<?php

use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('api.basic')->group(function () {
    Route::middleware('role:pelajar')->group(function () {
        Route::post('/courses/{courseId}/enrollments', [EnrollmentController::class, 'storeCourse'])->whereNumber('courseId');
        Route::post('/bootcamps/{bootcampId}/enrollments', [EnrollmentController::class, 'storeBootcamp'])->whereNumber('bootcampId');
        Route::get('/users/me/enrollments', [EnrollmentController::class, 'indexMine']);
        Route::get('/users/me/enrollments/{id}', [EnrollmentController::class, 'showMine'])->whereNumber('id');
        Route::patch('/users/me/enrollments/{id}', [EnrollmentController::class, 'updateMine'])->whereNumber('id');
        Route::post('/users/me/enrollments/{id}/cancel', [EnrollmentController::class, 'cancelMine'])->whereNumber('id');
    });

    Route::middleware('role:institusi')->prefix('institution')->group(function () {
        Route::get('/enrollments', [EnrollmentController::class, 'indexForInstitution']);
        Route::get('/enrollments/{id}', [EnrollmentController::class, 'showForInstitution'])->whereNumber('id');
    });
});

// PBI 20: pengumuman institusi dan platform.
Route::prefix('v1')->middleware('api.basic')->group(function () {
    Route::middleware('role:pelajar,institusi,admin')->group(function () {
        Route::get('/users/me/announcements', [AnnouncementController::class, 'indexMine']);
        Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])->whereNumber('id');
    });

    Route::middleware('role:institusi')->prefix('institution/announcements')->group(function () {
        Route::post('/', [AnnouncementController::class, 'storeForInstitution']);
        Route::get('/', [AnnouncementController::class, 'indexForInstitution']);
        Route::patch('/{id}', [AnnouncementController::class, 'updateForInstitution'])->whereNumber('id');
        Route::post('/{id}/publish', [AnnouncementController::class, 'publishForInstitution'])->whereNumber('id');
        Route::delete('/{id}', [AnnouncementController::class, 'destroyForInstitution'])->whereNumber('id');
    });

    Route::middleware('role:admin')->prefix('admin/announcements')->group(function () {
        Route::post('/', [AnnouncementController::class, 'storeForAdmin']);
        Route::get('/', [AnnouncementController::class, 'indexForAdmin']);
        Route::patch('/{id}', [AnnouncementController::class, 'updateForAdmin'])->whereNumber('id');
        Route::post('/{id}/publish', [AnnouncementController::class, 'publishForAdmin'])->whereNumber('id');
        Route::delete('/{id}', [AnnouncementController::class, 'destroyForAdmin'])->whereNumber('id');
    });
});
