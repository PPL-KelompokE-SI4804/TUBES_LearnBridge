<?php

use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\AnnouncementController as AnnouncementController;
use App\Http\Controllers\Api\V1\BookmarkApiController;
use App\Http\Controllers\Api\V1\CertificateApiController;
use App\Http\Controllers\Api\V1\MaterialNoteApiController;
use App\Http\Controllers\Api\V1\MaterialProgressController;
use App\Http\Controllers\Api\V1\QuestionController;
use App\Http\Controllers\Api\V1\QuizController;
use App\Http\Controllers\Api\V1\ReportApiController;
use App\Http\Middleware\FeatureApiErrors;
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

    // PBI 11 - Pencatatan dan pemantauan progres belajar per materi oleh pelajar.
    Route::middleware('role:pelajar')->group(function () {
        Route::post('/users/me/material-progress', [MaterialProgressController::class, 'store']);
        Route::get('/users/me/courses/{courseId}/progress', [MaterialProgressController::class, 'courseProgress'])->whereNumber('courseId');
        Route::get('/users/me/bootcamps/{bootcampId}/progress', [MaterialProgressController::class, 'bootcampProgress'])->whereNumber('bootcampId');
        Route::get('/users/me/material-progress/{materialId}', [MaterialProgressController::class, 'show'])->whereNumber('materialId');
        Route::patch('/users/me/material-progress/{materialId}', [MaterialProgressController::class, 'update'])->whereNumber('materialId');
    });

    // PBI 12 - Kuis yang dikerjakan pelajar pada program yang didaftarinya.
    Route::middleware('role:pelajar')->group(function () {
        Route::get('/quizzes/{id}', [QuizController::class, 'showForLearner'])->whereNumber('id');
    });

    // PBI 12 - Pengelolaan kuis oleh institusi pada program miliknya.
    Route::middleware('role:institusi')->prefix('institution')->group(function () {
        Route::post('/materials/{materialId}/quizzes', [QuizController::class, 'store'])->whereNumber('materialId');
        Route::get('/quizzes', [QuizController::class, 'indexForInstitution']);
        Route::get('/quizzes/{id}', [QuizController::class, 'showForInstitution'])->whereNumber('id');
        Route::patch('/quizzes/{id}', [QuizController::class, 'updateForInstitution'])->whereNumber('id');
        Route::delete('/quizzes/{id}', [QuizController::class, 'destroyForInstitution'])->whereNumber('id');
    });

    // PBI 13 - Pengelolaan soal dan opsi jawaban oleh institusi.
    Route::middleware('role:institusi')->prefix('institution')->group(function () {
        Route::post('/quizzes/{quizId}/questions', [QuestionController::class, 'store'])->whereNumber('quizId');
        Route::get('/quizzes/{quizId}/questions', [QuestionController::class, 'indexForInstitution'])->whereNumber('quizId');
        Route::get('/questions/{id}', [QuestionController::class, 'showForInstitution'])->whereNumber('id');
        Route::patch('/questions/{id}', [QuestionController::class, 'updateForInstitution'])->whereNumber('id');
        Route::delete('/questions/{id}', [QuestionController::class, 'destroyForInstitution'])->whereNumber('id');
    });

    // PBI 12 & 13 - Peninjauan kuis dan soal oleh admin.
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::post('/materials/{materialId}/quizzes', [QuizController::class, 'store'])->whereNumber('materialId');
        Route::patch('/quizzes/{id}', [QuizController::class, 'updateForInstitution'])->whereNumber('id');
        Route::delete('/quizzes/{id}', [QuizController::class, 'destroyForInstitution'])->whereNumber('id');
        Route::post('/quizzes/{quizId}/questions', [QuestionController::class, 'store'])->whereNumber('quizId');
        Route::patch('/questions/{id}', [QuestionController::class, 'updateForInstitution'])->whereNumber('id');
        Route::delete('/questions/{id}', [QuestionController::class, 'destroyForInstitution'])->whereNumber('id');
        Route::get('/quizzes', [QuizController::class, 'indexForAdmin']);
        Route::get('/quizzes/{id}', [QuizController::class, 'showForAdmin'])->whereNumber('id');
        Route::patch('/quizzes/{id}/status', [QuizController::class, 'updateStatusByAdmin'])->whereNumber('id');
        Route::get('/questions', [QuestionController::class, 'indexForAdmin']);
        Route::get('/questions/{id}', [QuestionController::class, 'showForAdmin'])->whereNumber('id');
    });
});

// PBI 17 - Pengelolaan forum diskusi oleh pelajar dan admin.
Route::prefix('v1')->middleware('api.basic')->group(function () {
    Route::middleware('role:pelajar,admin')->group(function () {
        Route::get('/forum-threads', [\App\Http\Controllers\Api\ForumThreadController::class, 'index']);
        Route::post('/forum-threads', [\App\Http\Controllers\Api\ForumThreadController::class, 'store']);
        Route::get('/forum-threads/{id}', [\App\Http\Controllers\Api\ForumThreadController::class, 'show'])->whereNumber('id');
        Route::put('/forum-threads/{id}', [\App\Http\Controllers\Api\ForumThreadController::class, 'update'])->whereNumber('id');
        Route::patch('/forum-threads/{id}/status', [\App\Http\Controllers\Api\ForumThreadController::class, 'updateStatus'])->whereNumber('id');
        Route::delete('/forum-threads/{id}', [\App\Http\Controllers\Api\ForumThreadController::class, 'destroy'])->whereNumber('id');
    });

    // PBI 18 - Pengelolaan komentar dan balasan pada topik diskusi.
    Route::middleware('role:pelajar,admin')->group(function () {
        Route::get('/forum-threads/{threadId}/comments', [\App\Http\Controllers\Api\ForumCommentController::class, 'index'])->whereNumber('threadId');
        Route::post('/forum-threads/{threadId}/comments', [\App\Http\Controllers\Api\ForumCommentController::class, 'store'])->whereNumber('threadId');
        Route::get('/forum-threads/{threadId}/comments/{commentId}', [\App\Http\Controllers\Api\ForumCommentController::class, 'show'])->whereNumber(['threadId', 'commentId']);
        Route::put('/forum-threads/{threadId}/comments/{commentId}', [\App\Http\Controllers\Api\ForumCommentController::class, 'update'])->whereNumber(['threadId', 'commentId']);
        Route::delete('/forum-threads/{threadId}/comments/{commentId}', [\App\Http\Controllers\Api\ForumCommentController::class, 'destroy'])->whereNumber(['threadId', 'commentId']);
    });
});

// PBI 21 - pelaporan konten dan tindak lanjut admin.
Route::prefix('v1')->middleware('api.basic')->group(function () {
    Route::middleware('role:pelajar,institusi,admin')->group(function () {
        Route::post('/reports', [ReportApiController::class, 'store']);
        Route::get('/users/me/reports', [ReportApiController::class, 'indexMine']);
        Route::get('/users/me/reports/{id}', [ReportApiController::class, 'showMine'])->whereNumber('id');
    });

    Route::middleware('role:admin')->prefix('admin/reports')->group(function () {
        Route::get('/', [ReportApiController::class, 'indexForAdmin']);
        Route::get('/{id}', [ReportApiController::class, 'showForAdmin'])->whereNumber('id');
        Route::patch('/{id}', [ReportApiController::class, 'updateForAdmin'])->whereNumber('id');
        Route::post('/{id}/resolve', [ReportApiController::class, 'resolve'])->whereNumber('id');
        Route::post('/{id}/dismiss', [ReportApiController::class, 'dismiss'])->whereNumber('id');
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

// PBI 14 - Sertifikat. Tidak ada update/delete: koreksi lewat pencabutan lalu penerbitan ulang.
// PBI 15 - Catatan pribadi pada materi. PBI 16 - Bookmark kursus (tanpa update).
// FeatureApiErrors dipasang paling luar agar 401/403/404/422/429 berformat { message, errors }.
Route::prefix('v1')->middleware([FeatureApiErrors::class, 'api.basic'])->group(function () {
    Route::middleware('role:admin')->prefix('admin/certificates')->group(function () {
        Route::post('/', [CertificateApiController::class, 'store']);
        Route::get('/', [CertificateApiController::class, 'indexForAdmin']);
        Route::get('/{id}', [CertificateApiController::class, 'showForAdmin'])->whereNumber('id');
        Route::post('/{id}/revoke', [CertificateApiController::class, 'revoke'])->whereNumber('id');
    });

    Route::middleware('role:pelajar')->group(function () {
        Route::get('/users/me/certificates', [CertificateApiController::class, 'indexMine']);

        Route::post('/materials/{materialId}/notes', [MaterialNoteApiController::class, 'storeForMaterial'])->whereNumber('materialId');
        Route::get('/materials/{materialId}/notes', [MaterialNoteApiController::class, 'indexForMaterial'])->whereNumber('materialId');
        Route::prefix('/users/me/material-notes')->group(function () {
            Route::get('/', [MaterialNoteApiController::class, 'indexMine']);
            Route::get('/{id}', [MaterialNoteApiController::class, 'showMine'])->whereNumber('id');
            Route::patch('/{id}', [MaterialNoteApiController::class, 'updateMine'])->whereNumber('id');
            Route::delete('/{id}', [MaterialNoteApiController::class, 'destroyMine'])->whereNumber('id');
        });

        Route::post('/users/me/bookmarks', [BookmarkApiController::class, 'store']);
        Route::get('/users/me/bookmarks', [BookmarkApiController::class, 'index']);
        Route::get('/users/me/bookmarks/{courseId}', [BookmarkApiController::class, 'show'])->whereNumber('courseId');
        Route::delete('/users/me/bookmarks/{courseId}', [BookmarkApiController::class, 'destroy'])->whereNumber('courseId');
    });
});

// PBI 14 - Verifikasi keaslian sertifikat bersifat publik (tanpa api.basic), dibatasi laju permintaannya.
Route::prefix('v1')->middleware([FeatureApiErrors::class, 'throttle:60,1'])->group(function () {
    Route::get('/certificates/verify', [CertificateApiController::class, 'verifyWithoutCode']);
    Route::get('/certificates/verify/{verificationCode}', [CertificateApiController::class, 'verify']);
});
