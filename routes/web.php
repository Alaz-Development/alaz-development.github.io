<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\PreventAccessWhenInstalled;
use Illuminate\Support\Facades\Route;

// Web Kurulum Sihirbazı (SSH'sız paylaşımlı hosting kurulumu)
Route::prefix('install')
    ->name('installer.')
    ->middleware([PreventAccessWhenInstalled::class, 'throttle:30,1'])
    ->group(function (): void {
        Route::get('/', [InstallerController::class, 'welcome'])->name('welcome');
        Route::get('/database', [InstallerController::class, 'database'])->name('database');
        Route::post('/database/test', [InstallerController::class, 'testDatabase'])->name('database.test');
        Route::post('/database', [InstallerController::class, 'saveDatabase'])->name('database.save');
        Route::get('/admin', [InstallerController::class, 'admin'])->name('admin');
        Route::post('/finish', [InstallerController::class, 'finish'])->name('finish');
        Route::get('/complete', [InstallerController::class, 'complete'])->name('complete');
    });

// Ana Sayfa ve Sabit Rotalar (Mevcut URL yapıları %100 korunur)
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/uygulamalar', [SiteController::class, 'apps'])->name('apps');
Route::get('/klinik-paketleri', [SiteController::class, 'klinikPackages'])->name('packages.klinik');
Route::get('/petshop-paketleri', [SiteController::class, 'petshopPackages'])->name('packages.petshop');

// Blog
Route::get('/blog', [SiteController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [SiteController::class, 'blogShow'])->name('blog.show');

// İletişim ve Paket Teklif Formları
Route::post('/iletisim-gonder', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// SEO & Mağaza Doğrulama Dosyaları
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');
Route::get('/app-ads.txt', [SiteController::class, 'appAds'])->name('app-ads');

// Paylaşımlı hosting (symlink/artisan olmadan ve LiteSpeed /storage engeline takılmadan) medya servisi
Route::get('/uploads/{path}', [SiteController::class, 'publicStorage'])
    ->where('path', '.*')
    ->name('storage.uploads');

Route::get('/storage/{path}', [SiteController::class, 'publicStorage'])
    ->where('path', '.*')
    ->name('storage.public');

// Tüm Yasal Sözleşmeler (gizlilik-sozlesmesi, kullanim-kosullari, kvkk, *-gizlilik, *-kosullar) ve Özel Sayfalar
Route::get('/{slug}', [SiteController::class, 'page'])
    ->where('slug', '^(?!admin(?:/|$)|api(?:/|$)|livewire(?:/|$)|filament(?:/|$)|install(?:/|$)|up$|storage(?:/|$)|uploads(?:/|$)|assets(?:/|$))[A-Za-z0-9\-_]+$')
    ->name('page.show');
