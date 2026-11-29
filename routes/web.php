<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// ================= ADMIN =================
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\KelasController as AdminKelasController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;

// ================= DOSEN =================
use App\Http\Controllers\Dosen\DashboardController as DosenDashboard;
use App\Http\Controllers\Dosen\KelasController as DosenKelasController;
use App\Http\Controllers\Dosen\KelasMahasiswaController;
use App\Http\Controllers\Dosen\TugasController;
use App\Http\Controllers\Dosen\VideoController;


// ================= MAHASISWA =================
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\KelasController as MahasiswaKelasController;
use App\Http\Controllers\Mahasiswa\PengumpulanTugasController;
use App\Http\Controllers\Mahasiswa\NilaiController;
use App\Http\Controllers\Mahasiswa\NotificationController;

// HELPDESK
use App\Http\Controllers\HelpdeskController;
use App\Http\Controllers\LabController;
/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/



Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFILE (SEMUA ROLE)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    

    Route::get('/helpdesk/messages',
        [HelpdeskController::class, 'fetch']);

    Route::post('/helpdesk/send',
        [HelpdeskController::class, 'send']);

      // ================= LAB PYTHON (SEMUA ROLE) =================
    Route::get('/lab', [LabController::class, 'index'])->name('lab.index');
    Route::post('/dosen/lab/{id}/end', [LabController::class, 'endSession'])->name('dosen.lab.end');
    Route::post('/dosen/lab/{id}/grade/{submissionId}', [LabController::class, 'gradeSubmission'])->name('dosen.lab.grade');
    Route::get('/dosen/lab/{id}/report', [LabController::class, 'report'])->name('dosen.lab.report');
    Route::get('/dosen/lab/{id}/export', [LabController::class, 'exportReport'])->name('dosen.lab.export');
    Route::post('/dosen/lab/{id}/analyze/{submissionId}', [LabController::class, 'analyzeSubmission'])->name('dosen.lab.analyze');
    Route::get('/mahasiswa/lab/{id}/status', [LabController::class, 'checkStatus'])->name('mahasiswa.lab.status');
    
    /*
    |--------------------------------------------------------------------------
    | ================= ADMIN AREA =================
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboard::class, 'index'])
                ->name('dashboard');

            Route::resource('mata-kuliah', MataKuliahController::class);
            Route::resource('kelas', AdminKelasController::class);
            Route::resource('pengguna', UserController::class)
                ->except(['create', 'store', 'show']);

            // Dosen manual
            Route::get('pengguna/dosen/create', [UserController::class, 'createDosen'])
                ->name('pengguna.dosen.create');

            Route::post('pengguna/dosen/store', [UserController::class, 'storeDosen'])
                ->name('pengguna.dosen.store');

            // Import mahasiswa
            Route::get('pengguna/import', [UserController::class, 'importForm'])
                ->name('pengguna.import.form');

            Route::post('pengguna/import', [UserController::class, 'importMahasiswa'])
                ->name('pengguna.import');

            // Laporan
            Route::get('laporan', [LaporanController::class, 'index'])
                ->name('laporan.index');

            // ================= HELPDESK ADMIN =================
            Route::get('/helpdesk', 
                [HelpdeskController::class, 'adminIndex'])
                ->name('helpdesk');

            Route::get('/helpdesk/{user}', 
                [HelpdeskController::class, 'adminFetch'])
                ->name('helpdesk.fetch');

            Route::post('/helpdesk/{user}', 
                [HelpdeskController::class, 'adminSend'])
                ->name('helpdesk.send');

            Route::get('/helpdesk-unread-count', 
                [HelpdeskController::class, 'adminUnreadCount'])
            ->name('helpdesk.unread.count');
        });

    /*
    |--------------------------------------------------------------------------
    | ================= DOSEN AREA =================
    |--------------------------------------------------------------------------
    */
    Route::prefix('dosen')
        ->name('dosen.')
        ->middleware('role:dosen')
        ->group(function () {

            // ================= DASHBOARD =================
            Route::get('/dashboard', [DosenDashboard::class, 'index'])
                ->name('dashboard');

            // ================= KELAS =================
            Route::get('/kelas', [DosenKelasController::class, 'index'])
                ->name('kelas.index');

            Route::get('/kelas/create', [DosenKelasController::class, 'create'])
                ->name('kelas.create');

            Route::post('/kelas', [DosenKelasController::class, 'store'])
                ->name('kelas.store');

            Route::get('/kelas/{kelas}', [DosenKelasController::class, 'show'])
                ->name('kelas.show');
                
            Route::put('/kelas/{kelas}', [DosenKelasController::class, 'update'])
                ->name('kelas.update');

            Route::delete('/kelas/{kelas}', [DosenKelasController::class, 'destroy'])
                ->name('kelas.destroy');

            Route::post('/kelas/{kelas}/token', [DosenKelasController::class, 'generateToken'])
                ->name('kelas.token');

            Route::get('/kelas/{kelas}/mahasiswa', [KelasMahasiswaController::class, 'index'])
                ->name('kelas.mahasiswa');

            // ================= SECTION (PERTEMUAN) =================
            Route::get('/kelas/{kelas}/section/create',
                [\App\Http\Controllers\Dosen\SectionController::class, 'create']
            )->name('section.create');

            Route::post('/kelas/{kelas}/section',
                [\App\Http\Controllers\Dosen\SectionController::class, 'store']
            )->name('section.store');

            Route::get('/section/{id}',
                [\App\Http\Controllers\Dosen\SectionController::class, 'show']
            )->name('section.show');

            Route::put('/section/{id}',
                [\App\Http\Controllers\Dosen\SectionController::class, 'update']
            )->name('section.update');

            Route::delete('/section/{id}',
                [\App\Http\Controllers\Dosen\SectionController::class, 'destroy']
            )->name('section.destroy');
            
            

            // ================= PRAKTIKUM =================
            Route::get('/section/{id}/praktikum',
                [\App\Http\Controllers\Dosen\PraktikumController::class, 'show']
            )->name('section.praktikum');

            Route::post('/section/{id}/praktikum',
                [\App\Http\Controllers\Dosen\PraktikumController::class, 'store']
            )->name('praktikum.store');

            Route::delete('/praktikum/{id}',
                [\App\Http\Controllers\Dosen\PraktikumController::class, 'destroy']
            )->name('praktikum.destroy');

            // ================= MATERI =================
            Route::get('/section/{id}/materi',
                [\App\Http\Controllers\Dosen\MateriController::class, 'index']
            )->name('section.materi');

            Route::post('/section/{id}/materi',
                [\App\Http\Controllers\Dosen\MateriController::class, 'store']
            )->name('materi.store');

            Route::get('/materi/{id}/edit',
                [\App\Http\Controllers\Dosen\MateriController::class, 'edit']
            )->name('materi.edit');

            Route::put('/materi/{id}',
                [\App\Http\Controllers\Dosen\MateriController::class, 'update']
            )->name('materi.update');

            Route::delete('/materi/{id}',
                [\App\Http\Controllers\Dosen\MateriController::class, 'destroy']
            )->name('materi.destroy');

            Route::get('/materi/{id}/download',
                [\App\Http\Controllers\Dosen\MateriController::class, 'download']
            )->name('materi.download');

            // ================= TUGAS =================
            Route::get('/section/{section}/tugas',
                [TugasController::class, 'index']
            )->name('section.tugas');

            Route::post('/section/{section}/tugas',
                [TugasController::class, 'store']
            )->name('section.tugas.store');

            Route::get('/tugas/{id}',
                [\App\Http\Controllers\Dosen\TugasController::class, 'show']
            )->name('tugas.show');

            Route::get('/tugas/{id}/edit',
                [TugasController::class, 'edit']
            )->name('tugas.edit');

            Route::put('/tugas/{id}',
                [TugasController::class, 'update']
            )->name('tugas.update');

            Route::delete('/tugas/{id}',
                [TugasController::class, 'destroy']
            )->name('tugas.destroy');

            Route::get('/tugas/{id}/submissions',
                [TugasController::class, 'submissions']
            )->name('tugas.submissions');

            Route::post('/pengumpulan/{id}/nilai',
                [TugasController::class, 'nilai']
            )->name('tugas.nilai');

            Route::get('/pengumpulan/{id}/download',
                [TugasController::class, 'downloadSubmission']
            )->name('pengumpulan.download');

            Route::get('/dosen/pengumpulan/{submission}/preview',
                [TugasController::class,'preview']
            )->name('pengumpulan.preview');

            Route::get('/tugas/{tugas}/download-all',
                [TugasController::class, 'downloadAll']
            )->name('tugas.downloadAll');

            // ================= PRESENSI =================
            Route::get('/kelas/{kelas}/presensi',
            [\App\Http\Controllers\Dosen\PresensiController::class, 'index']
            )->name('kelas.presensi');
            
            Route::get('/presensi/section/{id}',
            [\App\Http\Controllers\Dosen\PresensiController::class, 'showSection']
            )->name('presensi.section');
            
            Route::post('/presensi/section/{id}',
            [\App\Http\Controllers\Dosen\PresensiController::class, 'store']
            )->name('presensi.store');
            
            Route::get('/kelas/{kelas}/presensi-export',
            [\App\Http\Controllers\Dosen\PresensiController::class, 'exportKelas']
            )->name('presensi.export.kelas');
            
            // ================= VIDEO PEMBELAJARAN =================
            Route::get('/section/{section}/video',
                [VideoController::class, 'index']
            )->name('section.video.index');

            Route::post('/section/{section}/video',
                [VideoController::class, 'store']
            )->name('section.video.store');

            Route::put('/video/{video}',
                [VideoController::class, 'update']
            )->name('section.video.update');

            Route::delete('/video/{video}',
                [VideoController::class, 'destroy']
            )->name('section.video.destroy');


            
            
                        // ================= QUIZ =================
            Route::get('/section/{section}/quiz',
                [\App\Http\Controllers\Dosen\QuizController::class, 'index']
            )->name('section.quiz');

            Route::post('/section/{section}/quiz',
                [\App\Http\Controllers\Dosen\QuizController::class, 'store']
            )->name('section.quiz.store');
            
            Route::delete('/quiz/{quiz}',
                [\App\Http\Controllers\Dosen\QuizController::class, 'destroy']
            )->name('quiz.destroy');

            Route::put('/quiz/{quiz}', 
                [\App\Http\Controllers\Dosen\QuizController::class, 'update']
            )->name('quiz.update');

            Route::get('/quiz/{quiz}/questions',
                [\App\Http\Controllers\Dosen\QuizQuestionController::class, 'index']
            )->name('quiz.questions');

            Route::post('/quiz/{quiz}/questions',
                [\App\Http\Controllers\Dosen\QuizQuestionController::class, 'store']
            )->name('quiz.questions.store');

            Route::delete('/question/{question}',
                [\App\Http\Controllers\Dosen\QuizQuestionController::class, 'destroy']
            )->name('quiz.question.destroy');

            Route::put('quiz/question/{question}',
                [\App\Http\Controllers\Dosen\QuizQuestionController::class, 'update']
            )->name('quiz.question.update');
            
            Route::get('/quiz/{quiz}/results',
                [\App\Http\Controllers\Dosen\QuizResultController::class, 'index']
            )->name('quiz.results');

            Route::patch('/quiz/{quiz}/publish',
                [\App\Http\Controllers\Dosen\QuizController::class, 'publish']
            )->name('quiz.publish');

            Route::get('/quiz/{quiz}/results/{attempt}',
                [\App\Http\Controllers\Dosen\QuizResultController::class, 'detail']
            )->name('quiz.results.detail');

            Route::post('/quiz/{quiz}/review/{answer}',
                [\App\Http\Controllers\Dosen\QuizResultController::class, 'review']
            )->name('quiz.review');

            Route::get('/quiz/{quiz}/export',
                [\App\Http\Controllers\Dosen\QuizResultController::class, 'export']
            )->name('quiz.export');

            // KOMEN
            Route::post('/submission/{submission}/comment',
                [\App\Http\Controllers\Dosen\SubmissionCommentController::class, 'store']
            )->name('submission.comment');

            Route::post('/submission/{submission}/mark-read',
                [\App\Http\Controllers\Dosen\SubmissionCommentController::class, 'markRead']
            )->name('submission.comment.read');
            Route::post('/lab', [LabController::class, 'store'])->name('lab.store');
            Route::get('/lab/{id}/monitor', [LabController::class, 'monitor'])->name('lab.monitor');
        });


    /*
|--------------------------------------------------------------------------
| ================= MAHASISWA AREA =================
|--------------------------------------------------------------------------
*/
    Route::prefix('mahasiswa')
        ->name('mahasiswa.')
        ->middleware('role:mahasiswa')
        ->group(function () {

            // ================= DASHBOARD =================
            Route::get('/dashboard', [MahasiswaDashboard::class, 'index'])
                ->name('dashboard');

            // ================= KELAS =================
            Route::get('/kelas', [MahasiswaKelasController::class, 'index'])
                ->name('kelas.index');

            Route::post('/kelas/join', [MahasiswaKelasController::class, 'join'])
                ->name('kelas.join');

            Route::get('/kelas/{kelas}', [MahasiswaKelasController::class, 'show'])
                ->name('kelas.show');

            // ================= SECTION =================
            Route::get('/section/{id}',
                [\App\Http\Controllers\Mahasiswa\SectionController::class, 'show']
            )->name('section.show');

            // ================= NILAI =================
            Route::get('/nilai', [NilaiController::class, 'index'])
                ->name('nilai.index');

            // ================= TUGAS =================
            Route::post('/tugas/{id}/kumpul',
                [PengumpulanTugasController::class, 'store']
            )->name('tugas.kumpul');

            Route::get('/tugas/{id}/download',
                [\App\Http\Controllers\Mahasiswa\TugasController::class, 'download']
            )->name('tugas.download');

            // ================= MATERI =================
            Route::get('/materi/download/{id}',
                [\App\Http\Controllers\Mahasiswa\MateriController::class, 'download']
            )->name('materi.download');

            // ================= PRESENSI =================
            Route::post('/presensi/{section}',
                [\App\Http\Controllers\Mahasiswa\PresensiController::class, 'ambil']
            )->name('presensi.ambil');

            // ================= NOTIFIKASI =================
            Route::get('/notifications', [NotificationController::class, 'index'])
                ->name('notifications');

            Route::get('/notification/{id}/read', [NotificationController::class, 'read'])
                ->name('notification.read');

            Route::get('/notification/read-all', [NotificationController::class, 'readAll'])
                ->name('notification.readAll');

            //  QUIZ
             Route::get('/quiz/{quiz}/start',
            [\App\Http\Controllers\Mahasiswa\QuizController::class, 'start']
            )->name('quiz.start');

            Route::get('/quiz/{quiz}',
                [\App\Http\Controllers\Mahasiswa\QuizController::class, 'show']
            )->name('quiz.show');

            Route::get('/quiz/{quiz}/result',
                [\App\Http\Controllers\Mahasiswa\QuizController::class, 'result']
            )->name('quiz.result');

            Route::post('/quiz/{quiz}/submit',
                [\App\Http\Controllers\Mahasiswa\QuizController::class, 'submit']
            )->name('quiz.submit');

            // COMENT
            Route::post('/submission/{submission}/comment',
                [\App\Http\Controllers\Mahasiswa\SubmissionCommentController::class, 'store']
            )->name('submission.comment');

            // HELPDESK
            Route::get('/helpdesk/unread-count',
                [HelpdeskController::class, 'studentUnreadCount'])
            ->name('helpdesk.unread.count');

            Route::post('/helpdesk/mark-read',
                [HelpdeskController::class, 'studentMarkRead'])
            ->name('helpdesk.mark.read');
            Route::get('/lab/{id}/workspace', [LabController::class, 'workspace'])->name('lab.workspace');
            Route::post('/lab/{id}/sync', [LabController::class, 'syncCode'])->name('lab.sync');
        });

});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
