<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

Route::resource('members', App\Http\Controllers\MemberController::class);
Route::resource('events', App\Http\Controllers\EventController::class);
Route::resource('contributions', App\Http\Controllers\ContributionController::class);
Route::resource('activities', App\Http\Controllers\ActivityController::class);
Route::resource('associations', App\Http\Controllers\AssociationController::class);
Route::resource('notifications', App\Http\Controllers\NotificationController::class);

Route::post('/notifications/{notification}/mark-as-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');

// Routes d'export
Route::get('/exports', [App\Http\Controllers\ExportController::class, 'index'])->name('exports.index');
Route::get('/exports/members/pdf', [App\Http\Controllers\ExportController::class, 'membersPdf'])->name('exports.members.pdf');
Route::get('/exports/members/excel', [App\Http\Controllers\ExportController::class, 'membersExcel'])->name('exports.members.excel');
Route::get('/exports/events/pdf', [App\Http\Controllers\ExportController::class, 'eventsPdf'])->name('exports.events.pdf');
Route::get('/exports/events/excel', [App\Http\Controllers\ExportController::class, 'eventsExcel'])->name('exports.events.excel');
Route::get('/exports/contributions/pdf', [App\Http\Controllers\ExportController::class, 'contributionsPdf'])->name('exports.contributions.pdf');
Route::get('/exports/contributions/excel', [App\Http\Controllers\ExportController::class, 'contributionsExcel'])->name('exports.contributions.excel');
Route::get('/exports/activities/pdf', [App\Http\Controllers\ExportController::class, 'activitiesPdf'])->name('exports.activities.pdf');
Route::get('/exports/activities/excel', [App\Http\Controllers\ExportController::class, 'activitiesExcel'])->name('exports.activities.excel');