<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    KnowledgeBaseController,
    TicketController,
    ChatController
};

// Group your support-related API endpoints
Route::prefix('v1/support')->group(function () {

    //Knowledge Base Search
    Route::get('/search', [KnowledgeBaseController::class, 'apiSearch'])->name('api.support.search');

    //Tickets
    Route::post('/tickets', [TicketController::class, 'store'])->name('api.support.ticket.store');
    Route::get('/tickets/{ticketNumber}', [TicketController::class, 'show'])->name('api.support.ticket.show');

    //Chat
    Route::post('/chat/initiate', [ChatController::class, 'initiate'])->name('api.chat.initiate');
    Route::post('/chat/message', [ChatController::class, 'sendMessage'])->name('api.chat.message');
    Route::post('/chat/end', [ChatController::class, 'endChat'])->name('api.chat.end');
});
