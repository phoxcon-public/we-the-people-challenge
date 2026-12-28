<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\About;
use App\Livewire\Admin\Badges;
use App\Livewire\Admin\Stories as AdminStories;
use App\Livewire\Challenge;
use App\Livewire\Framework;
use App\Livewire\Stories;
use App\Livewire\Sponsers;
use App\Livewire\Contact;
use App\Livewire\Login;
use App\Livewire\Register;
use App\Livewire\User\Missions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

Route::get('/', Home::class)->name('home');
Route::get('/about', About::class)->name('about');
Route::get('/challenge', Challenge::class)->name('challenge');
Route::get('/framework', Framework::class)->name('framework');
Route::get('/stories', Stories::class)->name('stories');
Route::get('/sponsors', Sponsers::class)->name('sponsors');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/register', Register::class)->name('register');
Route::get('/story/{slug}', \App\Livewire\Story::class)->name('story');
Route::get('/leaderboard', \App\Livewire\Leaderboard::class)->name('leaderboard');
Route::get('/stewards', \App\Livewire\Stewards::class)->name('stewards');

Route::get('/login', Login::class)->name('login')->middleware('guest');
Route::get('/reset-password', \App\Livewire\ResetPassword::class)->name('reset-password');
Route::get('/dashboard', \App\Livewire\User\Dashboard::class)->name('dashboard');
Route::view('/welcome', 'welcome')->name('welcome');
Route::get('/assessment', \App\Livewire\User\Assesment::class)->name('assessment');

Route::middleware(['auth'])->group(function () {
    Route::get('/assessment-result', \App\Livewire\User\AssessmentResult::class)->name('assessment-result');
    Route::get('/achievements', \App\Livewire\User\Achievements::class)->name('achievements');
    Route::get('/user-leaderboard', \App\Livewire\User\Leaderboard::class)->name('user.leaderboard');
    Route::get('/journey', AdminStories::class)->name('journey');
    Route::get('/events', \App\Livewire\User\Events::class)->name('events');
    Route::get('/messages', \App\Livewire\User\Messages::class)->name('messages');
    Route::get('/donations', \App\Livewire\User\Donations::class)->name('donations');
    Route::get('/missions', Missions::class)->name('missions');
    Route::get('/profile', \App\Livewire\Profile::class)->name('profile');
});




Route::prefix('admin')->as('admin.')->group(function () {
    Route::get('login', \App\Livewire\Admin\Login::class)->name('login')->middleware('guest');
    Route::get('team-details', \App\Livewire\Admin\TeamDetail::class)->name('team-details');
    Route::get('user-details', \App\Livewire\Admin\UserDetail::class)->name('user-details');
    Route::get('media-library', \App\Livewire\Admin\MediaLibrary::class)->name('media-library');
    Route::get('mission-approval', \App\Livewire\Admin\MissonApproval::class)->name('mission-approval');
    Route::get('community-media-center', \App\Livewire\Admin\CommunityMediaCenter::class)->name('community-media-center');
    Route::get('badge-management', \App\Livewire\Admin\BadgeManagement::class)->name('badge-management');
    Route::get('teams', \App\Livewire\Admin\Teams::class)->name('teams');
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/stories', \App\Livewire\Admin\Stories::class)->name('stories');
    Route::get('/sponsors', \App\Livewire\Admin\Sponsers::class)->name('sponsors');
    Route::get('/events', \App\Livewire\Admin\Events::class)->name('events');
    Route::get('/missions', \App\Livewire\Admin\Missions::class)->name('missions');
    Route::get('/badges', Badges::class)->name('badges');
    Route::get('/users', \App\Livewire\Admin\Users::class)->name('users');
});





Route::get('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');


Route::get('setup', function () {
    Artisan::call('migrate');
    Artisan::call('db:seed');
    Artisan::call('storage:link');

    return 'Setup completed successfully';
});
