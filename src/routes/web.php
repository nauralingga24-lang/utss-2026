<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\HomePage;
use App\Livewire\Pages\ProjectIndex;
use App\Livewire\Pages\ProjectShow;
use App\Livewire\Pages\ContactPage;

Route::get('/', HomePage::class)->name('home');

Route::get('/projects', ProjectIndex::class)->name('projects.index');
Route::get('/projects/{slug}', ProjectShow::class)->name('projects.show');

Route::get('/contact', ContactPage::class)->name('contact');