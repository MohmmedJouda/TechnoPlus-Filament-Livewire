<?php

use App\Livewire\BlogDetail;
use App\Livewire\ShowBlog;
use App\Livewire\ShowContactPage;
use App\Livewire\ShowFaqPage;
use App\Livewire\ShowHome;
use App\Livewire\ShowPage;
use App\Livewire\ShowService;
use App\Livewire\ShowServicePage;
use App\Livewire\ShowTeamPage;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get("/", ShowHome::class . "")->name("home");
Route::get("/services", ShowServicePage::class . "")->name("ServicesPage");
Route::get("/services/{id}", ShowService::class . "")->name("ShowService");
Route::get("/team", ShowTeamPage::class . "")->name("TeamPage");
Route::get("/blog", ShowBlog::class . "")->name("BlogPage");
Route::get("/blog/{id}", BlogDetail::class . "")->name("BlogDetails");
Route::get("/faqs", ShowFaqPage::class . "")->name("FaqPage");
Route::get("/page/{id}", ShowPage::class . "")->name("ShowPage");
Route::get("/contact", ShowContactPage::class . "")->name("ContactPage");
