<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Livewire\CreatePost;
use App\Livewire\Dashboard;
use App\Livewire\EditPost;
use App\Livewire\MyPosts;
use App\Livewire\ShowPosts;
use App\Livewire\ShowPost;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)
    ->middleware('auth', 'verified')
    ->name('dashboard');

    Route::get('/posts/create', CreatePost::class)->name('posts.create');
    Route::get('/my-posts', MyPosts::class)->name('my-posts');
    Route::get('/posts/{post}/edit', EditPost::class)->name('posts.edit');

    Route::redirect('settings', 'settings/profile');
    
    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');
    
    Route::get('settings/two-factor', TwoFactor::class)
    ->middleware(
        when(
            Features::canManageTwoFactorAuthentication()
            && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
            ['password.confirm'],
            [],
            ),
            )
            ->name('two-factor.show');
});

Route::get('/posts', ShowPosts::class)->name('posts.index');
Route::get('/posts/{post}', ShowPost::class)->name('posts.show');