<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/invitations/admin/new-company', [InvitationController::class, 'createAdminInNewCompany'])->name('invitations.admin-new-company.create');
    Route::post('/invitations/admin/new-company', [InvitationController::class, 'storeAdminInNewCompany'])->name('invitations.admin-new-company.store');

    Route::get('/invitations/member', [InvitationController::class, 'createMember'])->name('invitations.member.create');
    Route::post('/invitations/member', [InvitationController::class, 'storeMember'])->name('invitations.member.store');

    Route::get('/short-urls', [ShortUrlController::class, 'index'])->name('short-urls.index');
    Route::get('/short-urls/create', [ShortUrlController::class, 'create'])->name('short-urls.create');
    Route::post('/short-urls', [ShortUrlController::class, 'store'])->name('short-urls.store');

    Route::get('/s/{code}', [ShortUrlController::class, 'resolve'])->name('short-urls.resolve');
});

Route::get('/invitations/accept/{token}', [InvitationController::class, 'acceptForm'])->middleware('guest')->name('invitations.accept.form');
Route::post('/invitations/accept/{token}', [InvitationController::class, 'accept'])->middleware('guest')->name('invitations.accept');

require __DIR__.'/auth.php';
