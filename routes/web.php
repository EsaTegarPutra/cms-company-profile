<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssetCompanyController;
use App\Http\Controllers\BannerLandingController;
use App\Http\Controllers\BoardCompanyController;
use App\Http\Controllers\CategoryAssetController;
use App\Http\Controllers\EventLandingController;
use App\Http\Controllers\FeatureLandingController;
use App\Http\Controllers\GalleryLandingController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LandingSettingController;
use App\Http\Controllers\MitraCompanyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('maintenance.mode')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing_page');
    Route::get('/about', [LandingController::class, 'about'])->name('about_page');
    Route::get('/event', [LandingController::class, 'event'])->name('event_page');
    Route::get('/asset', [LandingController::class, 'asset'])->name('asset_page');
    Route::get('/contact', [LandingController::class, 'contact'])->name('contact_page');
    Route::post('/contact/wa', [LandingController::class, 'sendToWhatsapp'])->name('contact.wa');
    Route::get('/event/{id}', [LandingController::class, 'showEvent'])->name('show_event_page');
    Route::get('/asset/{id}', [LandingController::class, 'showAsset'])->name('show_asset_page');
});
Route::prefix('admin')->name('admin.')->group(function () {
    // Route::get('/auth/{key?}', [AdminAuthController::class, 'showLogin'])->name('show_login');
    // Route::post('/auth/{key?}', [AdminAuthController::class, 'login'])->name('login');
    Route::get('/auth', [AdminAuthController::class, 'showLogin'])->name('show_login');
    Route::post('/auth', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard_page');
        Route::prefix('pengurus')->name('pengurus.')->group(function () {
            Route::get('/', [BoardCompanyController::class, 'listBoard'])->name('board_page');
            Route::post('/store', [BoardCompanyController::class, 'storeBoard'])->name('store');
            Route::put('/update/{id}', [BoardCompanyController::class, 'updateBoard'])->name('update');
            Route::delete('/destroy/{id}', [BoardCompanyController::class, 'destroyBoard'])->name('destroy');
        });

        Route::prefix('aset')->name('asset.')->group(function () {
            Route::get('/', [AssetCompanyController::class, 'listAsset'])->name('asset_page');
            Route::post('/store', [AssetCompanyController::class, 'storeAsset'])->name('store');
            Route::put('/update/{id}', [AssetCompanyController::class, 'updateAsset'])->name('update');
            Route::delete('/destroy/{id}', [AssetCompanyController::class, 'destroyAsset'])->name('destroy');
        });

        Route::prefix('category')->name('category.')->group(function () {
            Route::get('/', [CategoryAssetController::class, 'listCategory'])->name('category_page');
            Route::post('/store', [CategoryAssetController::class, 'storeCategory'])->name('store');
            Route::put('/update/{id}', [CategoryAssetController::class, 'updateCategory'])->name('update');
            Route::delete('/destroy/{id}', [CategoryAssetController::class, 'destroyCategory'])->name('destroy');
        });

        Route::prefix('mitra')->name('mitra.')->group(function () {
            Route::get('/', [MitraCompanyController::class, 'listMitra'])->name('mitra_page');
            Route::post('/store', [MitraCompanyController::class, 'storeMitra'])->name('store');
            Route::put('/update/{id}', [MitraCompanyController::class, 'updateMitra'])->name('update');
            Route::delete('/destroy/{id}', [MitraCompanyController::class, 'destroyMitra'])->name('destroy');
        });

        Route::prefix('setting')->name('setting.')->group(function () {
            Route::get('/', [LandingSettingController::class, 'index'])->name('setting_page');

            // ===================== GENERAL CONTENT =====================
            Route::prefix('general-landing')->name('general-landing.')->group(function () {
                Route::put('/', [LandingSettingController::class, 'updateGeneralLanding'])->name('update');
            });

            // ===================== PROFILE CONTENT =====================
            Route::prefix('about-landing')->name('about-landing.')->group(function () {
                Route::put('/', [LandingSettingController::class, 'updateAboutLanding'])->name('update');
            });

            // ===================== BANNER =====================
            Route::prefix('banner')->name('banner.')->group(function () {
                Route::post('/', [BannerLandingController::class, 'storeBanner'])->name('store');
                Route::put('/{id}', [BannerLandingController::class, 'updateBanner'])->name('update');
                Route::delete('/{id}', [BannerLandingController::class, 'destroyBanner'])->name('destroy');
            });

            // ===================== BANNER CONTENT (Banner Content) =====================
            Route::prefix('banner-content')->name('banner-content.')->group(function () {
                Route::put('/', [LandingSettingController::class, 'updateBannerContent'])->name('update');
            });

            // ===================== GALLERY =====================
            Route::prefix('gallery')->name('gallery.')->group(function () {
                Route::post('/', [GalleryLandingController::class, 'storeGallery'])->name('store');
                Route::put('/{id}', [LandingSettingController::class, 'updateGallery'])->name('update');
                Route::delete('/{id}', [LandingSettingController::class, 'destroyGallery'])->name('destroy');
            });

            // ===================== BAGAN =====================
            Route::prefix('bagan')->name('bagan.')->group(function () {
                Route::post('/', [BannerLandingController::class, 'storeBagan'])->name('store');
                Route::put('/{id}', [BannerLandingController::class, 'updateBagan'])->name('update');
                Route::delete('/{id}', [BannerLandingController::class, 'destroyBagan'])->name('destroy');
            });

            // ===================== FEATURE =====================
            Route::prefix('feature')->name('feature.')->group(function () {
                Route::post('/', [FeatureLandingController::class, 'storeFeature'])->name('store');
                Route::put('/{id}', [FeatureLandingController::class, 'updateFeature'])->name('update');
                Route::delete('/{id}', [FeatureLandingController::class, 'destroyFeature'])->name('destroy');
            });

            // ===================== EVENT =====================
            Route::prefix('event')->name('event.')->group(function () {
                Route::post('/', [EventLandingController::class, 'storeEvent'])->name('store');
                Route::put('/{id}', [EventLandingController::class, 'updateEvent'])->name('update');
                Route::delete('/{id}', [EventLandingController::class, 'destroyEvent'])->name('destroy');
            });
        });
    });
});
