<?php

use App\Livewire\AboutPage;
use App\Livewire\ContactPage;
use App\Livewire\ExperiencePage;
use App\Livewire\HomePage;
use App\Livewire\ProjectDetail;
use App\Livewire\ProjectPage;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/', HomePage::class)->name('home');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/experience', ExperiencePage::class)->name('experience');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/projects', ProjectPage::class)->name('projects');
Route::get('/projects/{project:slug}', ProjectDetail::class)->name('projects.detail');
