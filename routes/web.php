<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'home')->name('home');
Volt::route('/about', 'about')->name('about');
Volt::route('/conditions', 'conditions')->name('conditions');
Volt::route('/procedures', 'procedures')->name('procedures');
Volt::route('/insights', 'insights')->name('insights');
Volt::route('/youtube', 'youtube')->name('youtube');
Volt::route('/contact', 'contact')->name('contact');
Volt::route('/blog', 'blog')->name('blog.index');
Volt::route('/blog/{slug}', 'blog-show')->name('blog.show');

Route::middleware('guest')->group(function (): void {
    Volt::route('/admin/login', 'admin.login')->name('admin.login');
});

Route::middleware('auth')->group(function (): void {
    Volt::route('/admin/appointments', 'admin.appointments')->name('admin.appointments.index');
    Volt::route('/admin/blog', 'admin.blog-index')->name('admin.blog.index');
    Volt::route('/admin/blog/create', 'admin.blog-form')->name('admin.blog.create');
    Volt::route('/admin/blog/{slug}/edit', 'admin.blog-form')->name('admin.blog.edit');

    Route::post('/admin/logout', function () {
        Auth::guard('web')->logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('admin.login');
    })->name('admin.logout');
});
