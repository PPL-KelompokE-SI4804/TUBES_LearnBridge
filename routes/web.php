<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\BootcampApiController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseApiController;
use App\Http\Controllers\CourseCatalogController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\InstitutionVerificationController;
use App\Http\Controllers\MaterialApiController;
use App\Http\Controllers\MaterialNoteController;
use App\Http\Controllers\MaterialPageController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\QuizPageController;
use App\Http\Controllers\QuestionPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect('/dashboard') : redirect('/login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm']);
    Route::post('/register', [AuthController::class, 'register']);
});

// PBI 14 - Verifikasi publik sertifikat, dapat diakses tanpa login.
// Form verifikasi tanpa JavaScript (?code=...), termasuk pesan khusus untuk kode kosong/salah format.
Route::get('/certificates/verify', [CertificateController::class, 'verifyForm']);
Route::get('/certificates/verify/{code}', [CertificateController::class, 'verify']);
Route::get('/sertifikat/verifikasi/{code}', [CertificateController::class, 'verify'])->name('certificate.verify');
Route::get('/profil/publik/{id}', [PortalController::class, 'publicProfile']);
Route::get('/profil/publik/{id}/foto', [PortalController::class, 'publicProfilePhoto'])->whereNumber('id')->name('public.profile.photo');
Route::get('/institusi/publik/{id}', [PortalController::class, 'publicInstitution']);

// PBI 16 - Katalog dan detail kursus web. Tombol bookmark hanya tampil untuk pelajar.
Route::get('/katalog', [CourseCatalogController::class, 'index']);
Route::get('/kursus/{id}', [CourseCatalogController::class, 'show'])->whereNumber('id');

// PBI 7 - API pengelolaan kursus. Endpoint institusi dan admin memakai sesi
// autentikasi aplikasi yang sama dengan portal web.
Route::prefix('api/v1')->group(function () {
    Route::get('/courses', [CourseApiController::class, 'catalog']);
    Route::get('/courses/{id}', [CourseApiController::class, 'publicShow'])->whereNumber('id');

    Route::middleware(['auth', 'role:institusi'])->prefix('institution/courses')->group(function () {
        Route::post('/', [CourseApiController::class, 'store']);
        Route::get('/', [CourseApiController::class, 'index']);
        Route::get('/{id}', [CourseApiController::class, 'show'])->whereNumber('id');
        Route::patch('/{id}', [CourseApiController::class, 'update'])->whereNumber('id');
        Route::post('/{id}/publish', [CourseApiController::class, 'publish'])->whereNumber('id');
        Route::post('/{id}/archive', [CourseApiController::class, 'archive'])->whereNumber('id');
        Route::delete('/{id}', [CourseApiController::class, 'destroy'])->whereNumber('id');
    });

    Route::middleware(['auth', 'role:admin'])->prefix('admin/courses')->group(function () {
        Route::get('/', [CourseApiController::class, 'adminIndex']);
        Route::get('/{id}', [CourseApiController::class, 'adminShow'])->whereNumber('id');
        Route::patch('/{id}/status', [CourseApiController::class, 'updateStatus'])->whereNumber('id');
    });

    Route::get('/bootcamps', [BootcampApiController::class, 'catalog']);
    Route::get('/bootcamps/{id}', [BootcampApiController::class, 'publicShow'])->whereNumber('id');

    Route::middleware(['auth', 'role:institusi'])->prefix('institution/bootcamps')->group(function () {
        Route::post('/', [BootcampApiController::class, 'store']);
        Route::get('/', [BootcampApiController::class, 'index']);
        Route::get('/{id}', [BootcampApiController::class, 'show'])->whereNumber('id');
        Route::patch('/{id}', [BootcampApiController::class, 'update'])->whereNumber('id');
        Route::post('/{id}/publish', [BootcampApiController::class, 'publish'])->whereNumber('id');
        Route::post('/{id}/archive', [BootcampApiController::class, 'archive'])->whereNumber('id');
        Route::delete('/{id}', [BootcampApiController::class, 'destroy'])->whereNumber('id');
    });

    Route::middleware(['auth', 'role:admin'])->prefix('admin/bootcamps')->group(function () {
        Route::get('/', [BootcampApiController::class, 'adminIndex']);
        Route::get('/{id}', [BootcampApiController::class, 'adminShow'])->whereNumber('id');
        Route::patch('/{id}/status', [BootcampApiController::class, 'updateStatus'])->whereNumber('id');
    });

    // PBI 9 - API pengelolaan materi pembelajaran.
    Route::middleware(['auth', 'role:institusi'])->prefix('institution/materials')->group(function () {
        Route::post('/', [MaterialApiController::class, 'store']);
        Route::get('/', [MaterialApiController::class, 'index']);
        Route::get('/{id}', [MaterialApiController::class, 'show'])->whereNumber('id');
        Route::patch('/{id}', [MaterialApiController::class, 'update'])->whereNumber('id');
        Route::delete('/{id}', [MaterialApiController::class, 'destroy'])->whereNumber('id');
    });

    Route::middleware(['auth', 'role:admin'])->prefix('admin/materials')->group(function () {
        Route::get('/', [MaterialApiController::class, 'adminIndex']);
        Route::get('/{id}', [MaterialApiController::class, 'adminShow'])->whereNumber('id');
        Route::delete('/{id}', [MaterialApiController::class, 'adminDestroy'])->whereNumber('id');
    });
});

// PBI 12 dan 13 - Halaman kuis
Route::middleware('auth')->group(function () {
    Route::get('/kuis', [QuizPageController::class, 'index'])
        ->name('kuis.index');

    Route::get('/kuis/{id}', [QuizPageController::class, 'show'])
        ->whereNumber('id')
        ->name('kuis.show');

    Route::get('/modul/kuis', [QuizPageController::class, 'index']);
});

Route::middleware(['auth', 'role:admin,institusi'])->group(function () {
    Route::post('/kuis', [QuizPageController::class, 'store'])->name('kuis.store');
    Route::patch('/kuis/{id}', [QuizPageController::class, 'update'])->whereNumber('id')->name('kuis.update');
    Route::delete('/kuis/{id}', [QuizPageController::class, 'destroy'])->whereNumber('id')->name('kuis.destroy');
});

// PBI 13 - Pengelolaan Soal dan Jawaban
Route::middleware('auth')->group(function () {

    Route::get('/soal', [QuestionPageController::class, 'index'])
        ->name('soal.index');

    Route::post('/soal', [QuestionPageController::class, 'store'])
        ->name('soal.store');

    Route::patch('/soal/{id}', [QuestionPageController::class, 'update'])
        ->whereNumber('id')
        ->name('soal.update');

    Route::delete('/soal/{id}', [QuestionPageController::class, 'destroy'])
        ->whereNumber('id')
        ->name('soal.destroy');

    Route::get('/modul/soal', [QuestionPageController::class, 'index']);

});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PortalController::class, 'index']);
    Route::get('/profil', [PortalController::class, 'profile'])->name('profile.edit');
    Route::get('/profil/foto', [PortalController::class, 'profilePhoto'])->name('profile.photo');
    Route::get('/bootcamp/{id}', [PortalController::class, 'showBootcamp'])->whereNumber('id')->name('bootcamp.show');
    Route::post('/bootcamp/{id}/materi', [PortalController::class, 'storeBootcampMaterial'])->whereNumber('id')->name('bootcamp.material.store');
    Route::post('/bootcamp/{id}/materi/{material}/complete', [PortalController::class, 'completeBootcampMaterial'])->whereNumber(['id', 'material'])->name('bootcamp.material.complete');
    Route::put('/bootcamp/{id}/materi/{material}', [PortalController::class, 'updateBootcampMaterial'])->whereNumber(['id', 'material'])->name('bootcamp.material.update');
    Route::delete('/bootcamp/{id}/materi/{material}', [PortalController::class, 'destroyBootcampMaterial'])->whereNumber(['id', 'material'])->name('bootcamp.material.destroy');

    Route::get('/course/{id}', [PortalController::class, 'showCourse'])->whereNumber('id')->name('course.show');
    Route::post('/course/{id}/materi', [PortalController::class, 'storeCourseMaterial'])->whereNumber('id')->name('course.material.store');
    Route::post('/course/{id}/materi/{material}/complete', [PortalController::class, 'completeCourseMaterial'])->whereNumber(['id', 'material'])->name('course.material.complete');
    Route::put('/course/{id}/materi/{material}', [PortalController::class, 'updateCourseMaterial'])->whereNumber(['id', 'material'])->name('course.material.update');
    Route::delete('/course/{id}/materi/{material}', [PortalController::class, 'destroyCourseMaterial'])->whereNumber(['id', 'material'])->name('course.material.destroy');
    Route::post('/profil', [PortalController::class, 'updateProfile']);
    Route::post('/profil/institusi', [PortalController::class, 'updateInstitutionProfile']);
    Route::get('/materi/{id}/berkas', [PortalController::class, 'downloadMaterial'])->name('material.file')->whereNumber('id');

    // PBI 14 - Sertifikat milik pelajar dan halaman cetak (pemilik atau admin).
    Route::middleware('role:pelajar')->group(function () {
        Route::get('/sertifikat-saya', [CertificateController::class, 'myCertificates']);
        Route::post('/sertifikat-saya/visibilitas', [CertificateController::class, 'updateVisibility']);
    });
    Route::get('/sertifikat/{id}/cetak', [CertificateController::class, 'printCertificate'])->whereNumber('id');
    // PBI 14 - Unduh sertifikat PDF (pemilik atau admin, lewat CertificatePolicy).
    Route::get('/sertifikat/{id}/pdf', [CertificateController::class, 'downloadPdf'])->whereNumber('id');

    // PBI 15 - Ruang Belajar: halaman detail materi tempat catatan dikelola.
    Route::get('/materi/{id}', [MaterialPageController::class, 'show'])->whereNumber('id');
    // PBI 20 - Route khusus Pengumuman, di samping route modul generik.
    Route::get('/modul/pengumuman', [PortalController::class, 'showAnnouncements']);
    Route::post('/modul/pengumuman', [PortalController::class, 'storeAnnouncement']);
    Route::get('/modul/pengumuman/{id}', [PortalController::class, 'showAnnouncement'])->whereNumber('id');
    Route::put('/modul/pengumuman/{id}', [PortalController::class, 'updateAnnouncement'])->whereNumber('id');
    Route::delete('/modul/pengumuman/{id}', [PortalController::class, 'destroyAnnouncement'])->whereNumber('id');
    Route::post('/modul/pengumuman/{id}/publish', [PortalController::class, 'publishAnnouncement'])->whereNumber('id');
    
    // PBI 17 - Halaman web forum diskusi (Judul, Isi, Pembuat, Jumlah Reply) & balasan thread.

    // PBI 17 & 18 - Halaman web forum diskusi (Judul, Isi, Pembuat, Jumlah Reply) & komentar.
    Route::middleware('role:pelajar,admin')->group(function () {
        Route::get('/modul/forum', [\App\Http\Controllers\ForumController::class, 'index'])->name('forum.index');
        Route::post('/modul/forum', [\App\Http\Controllers\ForumController::class, 'storeThread'])->name('forum.threads.store');
        Route::get('/modul/forum/{id}', [\App\Http\Controllers\ForumController::class, 'show'])->whereNumber('id')->name('forum.show');
        Route::put('/modul/forum/{id}', [\App\Http\Controllers\ForumController::class, 'updateThread'])->whereNumber('id')->name('forum.threads.update');
        Route::delete('/modul/forum/{id}', [\App\Http\Controllers\ForumController::class, 'destroyThread'])->whereNumber('id')->name('forum.threads.destroy');
        Route::post('/modul/forum/{id}/comments', [\App\Http\Controllers\ForumController::class, 'storeComment'])->whereNumber('id')->name('forum.comments.store');
        Route::put('/modul/forum/{id}/comments/{commentId}', [\App\Http\Controllers\ForumController::class, 'updateComment'])->whereNumber(['id', 'commentId'])->name('forum.comments.update');
        Route::delete('/modul/forum/{id}/comments/{commentId}', [\App\Http\Controllers\ForumController::class, 'destroyComment'])->whereNumber(['id', 'commentId'])->name('forum.comments.destroy');
    });

    // PBI 18 - Pusat Komentar & Moderasi (/modul/komentar) - wajib di atas /modul/{module}.
    Route::middleware('role:pelajar,admin')->group(function () {
        Route::get('/modul/komentar', [\App\Http\Controllers\CommentController::class, 'index'])->name('comments.index');
        Route::post('/modul/komentar', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
        Route::put('/modul/komentar/{id}', [\App\Http\Controllers\CommentController::class, 'update'])->whereNumber('id')->name('comments.update');
        Route::patch('/modul/komentar/{id}/moderate', [\App\Http\Controllers\CommentController::class, 'moderate'])->whereNumber('id')->name('comments.moderate');
        Route::delete('/modul/komentar/{id}', [\App\Http\Controllers\CommentController::class, 'destroy'])->whereNumber('id')->name('comments.destroy');
    });
    
     // PBI 19 - Modul Ulasan & Rating Program (/modul/ulasan) - wajib di atas /modul/{module}.
    Route::middleware('role:pelajar,admin')->group(function () {
        Route::get('/modul/ulasan', [\App\Http\Controllers\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/modul/ulasan', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
        Route::put('/modul/ulasan/{id}', [\App\Http\Controllers\ReviewController::class, 'update'])->whereNumber('id')->name('reviews.update');
        Route::delete('/modul/ulasan/{id}', [\App\Http\Controllers\ReviewController::class, 'destroy'])->whereNumber('id')->name('reviews.destroy');
    });
    
    Route::get('/modul/{module}', [PortalController::class, 'show'])->whereAlpha('module');
    Route::post('/modul/{module}', [PortalController::class, 'store'])->whereAlpha('module');
    Route::put('/modul/{module}/{id}', [PortalController::class, 'update'])->whereAlpha('module');
    Route::delete('/modul/{module}/{id}', [PortalController::class, 'destroy'])->whereAlpha('module');
    Route::post('/pendaftaran', [PortalController::class, 'enroll']);

    // PBI 16 - Bookmark kursus milik pelajar. Kepemilikan divalidasi dari sesi login.
    Route::middleware('role:pelajar')->group(function () {
        Route::get('/bookmark', [BookmarkController::class, 'index']);
        Route::post('/bookmark', [BookmarkController::class, 'store']);
        Route::delete('/bookmark', [BookmarkController::class, 'destroyMany']);
        Route::delete('/bookmark/{id}', [BookmarkController::class, 'destroy'])->whereNumber('id');
        Route::post('/bookmark/folder', [BookmarkController::class, 'storeFolder']);
        Route::put('/bookmark/folder/{id}', [BookmarkController::class, 'updateFolder'])->whereNumber('id');
        Route::delete('/bookmark/folder/{id}', [BookmarkController::class, 'destroyFolder'])->whereNumber('id');
        Route::patch('/bookmark/{id}/folder', [BookmarkController::class, 'moveToFolder'])->whereNumber('id');
        Route::put('/bookmark/{id}/catatan', [BookmarkController::class, 'updateNote'])->whereNumber('id');
    });

    // PBI 15 - Catatan belajar pribadi pelajar. material_id otomatis dari materi yang dibuka.
    Route::middleware('role:pelajar')->group(function () {
        Route::get('/catatan', [MaterialNoteController::class, 'index']);
        Route::post('/materi/{id}/catatan', [MaterialNoteController::class, 'store'])->whereNumber('id');
        Route::put('/catatan/{id}', [MaterialNoteController::class, 'update'])->whereNumber('id');
        Route::delete('/catatan/{id}', [MaterialNoteController::class, 'destroy'])->whereNumber('id');
        Route::patch('/catatan/{id}/pin', [MaterialNoteController::class, 'pin'])->whereNumber('id');
        Route::get('/catatan/ekspor/{format}', [MaterialNoteController::class, 'export'])->whereIn('format', ['txt', 'pdf']);
    });

    Route::middleware('role:pelajar')->group(function () {
        Route::post('/kuis/{id}/mulai', [\App\Http\Controllers\QuizAttemptController::class, 'start'])->whereNumber('id')->name('kuis.start');
        Route::get('/kuis/{id}/kerjakan', [\App\Http\Controllers\QuizAttemptController::class, 'work'])->whereNumber('id')->name('kuis.work');
        Route::post('/kuis/{id}/kumpulkan', [\App\Http\Controllers\QuizAttemptController::class, 'submit'])->whereNumber('id')->name('kuis.submit')->block(10, 10);
    });
    Route::post('/admin/laporan/{id}/tindak-lanjut', [PortalController::class, 'resolveReport'])->middleware('role:admin');
    Route::middleware('role:admin')->prefix('admin/laporan')->group(function () {
        Route::patch('/{id}', [PortalController::class, 'updateReport'])->whereNumber('id');
        Route::post('/{id}/resolve', [PortalController::class, 'resolveReport'])->whereNumber('id');
        Route::post('/{id}/dismiss', [PortalController::class, 'dismissReport'])->whereNumber('id');
    });

    Route::middleware('role:admin')->group(function () {
        // PBI 14 - Penerbitan dan pencabutan sertifikat oleh admin.
        Route::get('/admin/sertifikat', [CertificateController::class, 'create']);
        Route::post('/admin/sertifikat', [CertificateController::class, 'store']);
        Route::post('/admin/sertifikat/{id}/cabut', [CertificateController::class, 'revoke'])->whereNumber('id');

        Route::get('/admin/verifikasi-institusi', [InstitutionVerificationController::class, 'index']);
        Route::get('/admin/verifikasi-institusi/{id}', [InstitutionVerificationController::class, 'show'])->whereNumber('id');
        Route::post('/admin/verifikasi-institusi/{id}/setujui', [InstitutionVerificationController::class, 'approve'])->whereNumber('id');
        Route::post('/admin/verifikasi-institusi/{id}/tolak', [InstitutionVerificationController::class, 'reject'])->whereNumber('id');

        Route::get('/admin/institusi', [InstitutionController::class, 'index']);
        Route::get('/admin/institusi/tambah', [InstitutionController::class, 'create']);
        Route::post('/admin/institusi', [InstitutionController::class, 'store']);
        Route::get('/admin/institusi/{id}', [InstitutionController::class, 'show'])->whereNumber('id');
        Route::get('/admin/institusi/{id}/ubah', [InstitutionController::class, 'edit'])->whereNumber('id');
        Route::put('/admin/institusi/{id}/ubah', [InstitutionController::class, 'update'])->whereNumber('id');
        Route::delete('/admin/institusi/{id}', [InstitutionController::class, 'destroy'])->whereNumber('id');

        Route::get('/admin/kategori', [CategoryController::class, 'index']);
        Route::get('/admin/kategori/tambah', [CategoryController::class, 'create']);
        Route::post('/admin/kategori', [CategoryController::class, 'store']);
        Route::get('/admin/kategori/{id}/ubah', [CategoryController::class, 'edit'])->whereNumber('id');
        Route::put('/admin/kategori/{id}', [CategoryController::class, 'update'])->whereNumber('id');
        Route::delete('/admin/kategori/{id}', [CategoryController::class, 'destroy'])->whereNumber('id');
    });
});

