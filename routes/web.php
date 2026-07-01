<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// HOME
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin() ? redirect('/admin/dashboard') : redirect('/user/dashboard');
    }
    return view('home-new');
})->name('home');

Route::get('/test-gemini', function () {
    try {
        $response = app(\App\Services\GeminiService::class)->sendPrompt('Balas hanya kata: BERHASIL');
        $body = trim($response->body());
        $connected = $response->successful() && str_contains($body, 'BERHASIL');

        if ($connected) {
            return "Gemini Connection OK\nResponse: {$body}";
        }

        return "Gemini Connection Failed\nResponse: {$body}";
    } catch (\Throwable $e) {
        return "Gemini Connection Failed\nError: {$e->getMessage()}";
    }
});

// AUTH
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ADMIN ROUTES
Route::prefix('admin')->middleware(['auth', 'check.admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gejala
    Route::prefix('gejala')->name('gejala.')->group(function () {
        Route::get('/', [AdminController::class, 'indexGejala'])->name('index');
        Route::get('/create', [AdminController::class, 'createGejala'])->name('create');
        Route::post('/', [AdminController::class, 'storeGejala'])->name('store');
        Route::get('/{gejala}/edit', [AdminController::class, 'editGejala'])->name('edit');
        Route::put('/{gejala}', [AdminController::class, 'updateGejala'])->name('update');
        Route::delete('/{gejala}', [AdminController::class, 'deleteGejala'])->name('delete');
    });

    // Kerusakan
    Route::prefix('kerusakan')->name('kerusakan.')->group(function () {
        Route::get('/', [AdminController::class, 'indexKerusakan'])->name('index');
        Route::get('/create', [AdminController::class, 'createKerusakan'])->name('create');
        Route::post('/', [AdminController::class, 'storeKerusakan'])->name('store');
        Route::get('/{kerusakan}/edit', [AdminController::class, 'editKerusakan'])->name('edit');
        Route::put('/{kerusakan}', [AdminController::class, 'updateKerusakan'])->name('update');
        Route::delete('/{kerusakan}', [AdminController::class, 'deleteKerusakan'])->name('delete');
    });

    // Rule
    Route::prefix('rule')->name('rule.')->group(function () {
        Route::get('/', [AdminController::class, 'indexRule'])->name('index');
        Route::get('/create', [AdminController::class, 'createRule'])->name('create');
        Route::post('/', [AdminController::class, 'storeRule'])->name('store');
        Route::get('/{rule}/edit', [AdminController::class, 'editRule'])->name('edit');
        Route::put('/{rule}', [AdminController::class, 'updateRule'])->name('update');
        Route::delete('/{rule}', [AdminController::class, 'deleteRule'])->name('delete');
    });

    // User Management
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [AdminController::class, 'indexUser'])->name('index');
        Route::delete('/{user}', [AdminController::class, 'deleteUser'])->name('delete');
    });

    // Diagnosa History
    Route::prefix('diagnosa')->name('diagnosa.')->group(function () {
        Route::get('/', [AdminController::class, 'riwayatDiagnosa'])->name('riwayat');
        Route::get('/{diagnosa}', [AdminController::class, 'detailDiagnosa'])->name('detail');
    });

    Route::get('/chatbot-history', [AdminController::class, 'chatbotHistory'])->name('chatbot.history');
});

// USER ROUTES
Route::prefix('user')->middleware(['auth', 'check.user'])->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/diagnosa', [UserController::class, 'diagnosaForm'])->name('diagnosa');
    Route::get('/chatbot', function () {
        return view('user.chatbot');
    })->name('chatbot');
    Route::get('/chatbot/models', [\App\Http\Controllers\UserChatbotController::class, 'models'])->name('chatbot.models');
    Route::get('/chatbot/test-gemini', [\App\Http\Controllers\UserChatbotController::class, 'testGemini'])->name('chatbot.test-gemini');
    Route::get('/chatbot/riwayat', [\App\Http\Controllers\UserChatbotController::class, 'riwayat'])->name('chatbot.riwayat');
    Route::post('/proses-diagnosa', [UserController::class, 'prosesDiagnosa'])->name('proses');
    Route::post('/chatbot/extract-gejala', [\App\Http\Controllers\UserChatbotController::class, 'extractGejala'])->name('chatbot.extract-gejala');
    Route::get('/hasil/{diagnosa}', [UserController::class, 'hasilDiagnosa'])->name('hasil');
    Route::get('/riwayat', [UserController::class, 'riwayatDiagnosa'])->name('riwayat');
});
