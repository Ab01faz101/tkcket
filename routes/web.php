<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Ticket\TicketController;
use Illuminate\Support\Facades\Route;


// Authenticated Routes

Route::middleware('auth')->group(function () {
    Route::get('/', [TicketController::class, "home"])->name('home');

    Route::prefix("tickets")->name("ticket.")->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('home');
        Route::inertia('/create', 'app/tickets/Create')->name('create');
        Route::get('/{ticket}', [TicketController::class, 'show'])
            ->name('show');
    });

    Route::get('logout', [AuthController::class, 'logout'])
        ->middleware('throttle:5,1')
        ->name('auth.logout');


    // Admin

    Route::prefix("/admin")
        ->middleware(['auth', 'can:admin'])
        ->name("admin.")->group(function () {
        Route::get("/", [AdminController::class, "index"])->name("home");

        Route::prefix("/tickets")->name("ticket.")->group(function () {
            Route::get('/', [AdminController::class, 'tickets'])
                ->name('home');


            Route::get('/{ticket}', [AdminController::class, 'show'])
                ->name('show');




            Route::post('/accpet/{ticket}', [AdminController::class, 'acceptTicket'])->name('accept');
            Route::post('/bulk-update' , [AdminController::class, 'bulkUpdate'])->name('bulkUpdate');
        });




    });


    // Controller
    Route::prefix("app")->group(function () {
        Route::prefix("tickets")->group(function () {
            Route::post("/", [TicketController::class, 'create']);
            Route::get("/", [TicketController::class, 'index']);
            Route::get('/{ticket}', [TicketController::class, 'show']);
        });
    });

});


// Guest Routes

Route::middleware('guest')->group(function () {

    Route::inertia('/register', 'auth/register')
        ->name('register');

    Route::inertia('/login', 'auth/login')
        ->name('login');


    Route::prefix('auth')->group(function () {

        Route::post('register', [AuthController::class, 'register'])
            ->middleware('throttle:5,1')
            ->name('auth.register');

        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('auth.login');
    });


});
