<?php

use App\Http\Controllers\SitePageController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SitePageController::class, 'home'])->name('site.home');
Route::get('/home-modern', [SitePageController::class, 'homeModern'])->name('site.home-modern');
Route::get('/about', [SitePageController::class, 'about'])->name('site.about');
Route::get('/what-we-do', [SitePageController::class, 'causes'])->name('site.what-we-do');
Route::get('/causes', fn () => redirect()->route('site.what-we-do', [], 301))->name('site.causes');
Route::get('/projects', [SitePageController::class, 'projects'])->name('site.projects');
Route::get('/projects/{project:slug}', [SitePageController::class, 'project'])->name('site.project-single');
Route::get('/events', [SitePageController::class, 'events'])->name('site.events');
Route::get('/gallery', [SitePageController::class, 'gallery'])->name('site.gallery');
Route::get('/volunteers', [SitePageController::class, 'team'])->name('site.volunteers');
Route::get('/blog', [SitePageController::class, 'blog'])->name('site.blog');
Route::get('/blog-left-sidebar', [SitePageController::class, 'blogLeftSidebar'])->name('site.blog-left-sidebar');
Route::get('/blog-right-sidebar', [SitePageController::class, 'blogRightSidebar'])->name('site.blog-right-sidebar');
Route::get('/blog/{post:slug}', [SitePageController::class, 'post'])->name('site.blog-single');
Route::get('/contact', [SitePageController::class, 'contact'])->name('site.contact');
Route::post('/contact', [SitePageController::class, 'contactSubmit'])->name('site.contact-submit');
Route::get('/not-found', [SitePageController::class, 'notFound'])->name('site.not-found');
Route::get('/newsletter', [NewsletterController::class, 'show'])->name('newsletter.show');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::get('/mail/open/{token}.png', [NewsletterController::class, 'open'])->name('email-campaigns.open');
Route::get('/mail/click/{token}', [NewsletterController::class, 'click'])->name('email-campaigns.click');

Route::fallback(fn (SitePageController $controller) => response($controller->notFound(), 404));
