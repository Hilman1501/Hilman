<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationSettingController;
use App\Http\Controllers\NcrController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::middleware('web')->group(function () {
    Route::get('/login-by-hmac', [AuthController::class, 'loginByHmac']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Redirect root ke tickets
Route::get('/', function () {
    return redirect('/tickets');
});

/*
|--------------------------------------------------------------------------
| Super Access Department Switch Routes (EDC & Plant 1 Tangerang)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::post('/switch-department', [UserController::class, 'switchDepartment'])->name('user.switch-department');
    Route::post('/reset-department', [UserController::class, 'resetDepartment'])->name('user.reset-department');
});

/*
|--------------------------------------------------------------------------
| Dashboard Routes - PPIC & Logistic, Product Development & QA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.department:PPIC & Logistic,Product Development & QA'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
});

/*
|--------------------------------------------------------------------------
| Notification Settings Routes - MANAGERS ONLY
|--------------------------------------------------------------------------
| UPDATED: Only manager_logistik and manager_pdqa can access
*/
Route::middleware(['auth', 'check.manager'])->prefix('notifications')->group(function () {
    Route::get('/settings', [NotificationSettingController::class, 'index'])->name('notifications.settings');
    Route::get('/department-settings', [NotificationSettingController::class, 'getDepartmentSettings'])->name('notifications.department-settings');
    Route::post('/bulk-update', [NotificationSettingController::class, 'bulkUpdate'])->name('notifications.bulk-update');
    Route::post('/user/{userId}/update', [NotificationSettingController::class, 'updateUserSettings'])->name('notifications.user-update');
});

/*
|--------------------------------------------------------------------------
| NCR Routes - PPIC & Logistic and Product Development & QA ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.department:PPIC & Logistic,Product Development & QA'])->prefix('ncr')->group(function () {
    Route::get('/history', [NcrController::class, 'history'])->name('ncr.history');
    Route::get('/history-list', [NcrController::class, 'historyList'])->name('ncr.history-list');
    Route::get('/{id}', [NcrController::class, 'show'])->name('ncr.show')->where('id', '[0-9]+');
    Route::get('/{id}/messages', [NcrController::class, 'getMessages'])->name('ncr.messages')->where('id', '[0-9]+');
    Route::post('/{id}/feedback', [NcrController::class, 'storeFeedback'])->name('ncr.feedback.store');
    Route::post('/{id}/close-without-ncr', [NcrController::class, 'closeWithoutNcr'])->name('ncr.close-without');
    Route::post('/{id}/close-with-ncr', [NcrController::class, 'closeWithNcr'])->name('ncr.close-with');
    Route::put('/{id}/status', [NcrController::class, 'updateStatus'])->name('ncr.status.update');
});

/*
|--------------------------------------------------------------------------
| Ticket Routes - Require Authentication
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('tickets')->group(function () {
    // Semua department bisa akses list dan detail
    Route::get('/', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/list', [TicketController::class, 'list'])->name('tickets.list');
    
    // Show detail ticket
    Route::get('/{id}', [TicketController::class, 'show'])->name('tickets.show')->where('id', '[0-9]+');
    
    // ===== ROUTE: GET MESSAGES (Semua user yang ter-authentikasi) =====
    Route::get('/{id}/messages', [TicketController::class, 'getMessages'])->name('tickets.messages')->where('id', '[0-9]+');
    
    // Hanya Sales & Marketing yang bisa create ticket
    Route::middleware(['check.department:Sales & Marketing'])->group(function () {
        Route::get('/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/', [TicketController::class, 'store'])->name('tickets.store');
    });
    
    // PPIC & Logistic dan Product Development & QA bisa kasih feedback
    Route::middleware(['check.department:PPIC & Logistic,Product Development & QA,Sales & Marketing'])->group(function () {
        Route::post('/{id}/feedback', [TicketController::class, 'storeFeedback'])->name('tickets.feedback.store');
        Route::put('/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.status.update');
    });    
    
    // Sales & Marketing bisa kasih reply, delete, dan approve feedback
    Route::middleware(['check.department:Sales & Marketing'])->group(function () {
        Route::post('/{id}/reply', [TicketController::class, 'storeReply'])->name('tickets.reply.store');
        Route::delete('/{id}', [TicketController::class, 'destroy'])->name('tickets.destroy');
        Route::delete('/attachment/{id}', [TicketController::class, 'deleteAttachment'])->name('tickets.attachment.delete');
        Route::post('/{ticketId}/feedbacks/{feedbackId}/approve', [TicketController::class, 'approveFeedback'])->name('tickets.feedback.approve');
        Route::get('/waiting-approval-asm',[TicketController::class, 'waitingApprovalAsm'])->name('tickets.waiting-approval-asm');
        Route::post('/{id}/approve-asm', [TicketController::class, 'approveTicketAsm'])->name('tickets.approve.asm');
        Route::post('/{id}/reject-asm', [TicketController::class, 'rejectTicketAsm'])->name('tickets.reject.asm');
    });
});