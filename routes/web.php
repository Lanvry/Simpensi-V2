<?php

use App\Models\Letter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StatusSuratController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\LetterIncomingController;
use App\Http\Controllers\LetterOutgoingController;

Route::get('/', function () {
    return redirect()->route('login'); // tambahkan "return"
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/bidang', [BidangController::class, 'index'])->name('bidang.index');
    Route::resource('bidang', BidangController::class)->except(['index']);
    Route::get('/letterstatus', [StatusSuratController::class, 'index'])->name('statussurat.index');
    Route::get('/letters/incoming/responded', function () {
        return response()->json([
            'count' => Letter::where('jenis', 'incoming')
                ->where('responded', 0)
                ->count(),
        ]);
    });
    route::get('/schools', [SettingsController::class, 'schoolsData'])->name('schools.api');

    Route::resource('letterstatus', StatusSuratController::class)->except(['index']);
    Route::resource('classification', ClassificationController::class);
    Route::resource('users', UserController::class);
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::resource('profile', ProfileController::class);
    Route::put('/password/{id}', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::resource('letters/incoming', LetterIncomingController::class);
    Route::resource('letters/incoming/{letter}/reply', ReplyController::class)->except('update');
    Route::put('letters/outgoing/{reply}', [ReplyController::class, 'update'])->name('reply.update');
    Route::resource('letters/outgoing', LetterOutgoingController::class);

    Route::get('storage/surat_masuk/{filename}', function ($filename) {
        $path = storage_path('app/public/surat_masuk/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    })->where('filename', '.*');
    Route::get('storage/surat_keluar/{filename}', function ($filename) {
        $path = storage_path('app/public/surat_keluar/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    })->where('filename', '.*');
    Route::get('storage/school_logos/{filename}', function ($filename) {
        $path = storage_path('app/public/school_logos/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    })->where('filename', '.*');
});
