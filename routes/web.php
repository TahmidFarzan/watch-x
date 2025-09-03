<?php

use App\Http\Controllers\AuthController;

// Auth
use App\Http\Controllers\BackOffice\ActivityLogController;
use App\Http\Controllers\BackOffice\MediaController;
use App\Http\Controllers\BackOffice\SettingController;
use App\Http\Controllers\BackOffice\UploadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;

// Public
use Illuminate\Support\Facades\Route;
use romanzipp\QueueMonitor\Controllers\ShowQueueMonitorController;

Route::get('/', [PageController::class, 'home']);
Route::get('home', [PageController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::prefix('login')->group(function () {
        Route::get('/', [AuthController::class, 'loginForm'])->name('login'); // Default route name
        Route::post('/', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:3,1');
    });

    Route::prefix('register')->group(function () {
        Route::get('/', [AuthController::class, 'registerForm'])->name('register'); // Default route name
        Route::post('/', [AuthController::class, 'register'])->name('register.submit');
    });

    Route::prefix('forgot-password')->group(function () {
        Route::get('/', [AuthController::class, 'forgetPasswordForm'])->name('forgot-password');
        Route::post('/', [AuthController::class, 'forgotPassword'])->name('forgot-password.submit');
    });

    Route::prefix('password-reset')->group(function () {
        Route::get('{email}/{token}', [AuthController::class, 'resetPasswordForm'])->name('password.reset'); // Default route name
        Route::post('{email}/{token}', [AuthController::class, 'resetPassword'])->name('password.reset.submit');
    });
});

Route::prefix('search')->name('search.')->group(function () {
    // System
    Route::get('per-pages', [SearchController::class, 'perPages'])->name('per-pages');
    Route::get('genders', [SearchController::class, 'genders'])->name('genders');
    Route::get('religions', [SearchController::class, 'religions'])->name('religions');
    Route::get('marital-statuses', [SearchController::class, 'maritalStatuses'])->name('marital-statuses');
    Route::get('media-roles', [SearchController::class, 'mediaRoles'])->name('media-roles');

    Route::get('activity-log-events', [SearchController::class, 'activityLogEvents'])->name('activity-log-events');
    Route::get('activity-log-subject-types', [SearchController::class, 'activityLogSubjectTypes'])->name('activity-log-subject-types');

    Route::get('app-environments', [SearchController::class, 'appEnvironments'])->name('app-environments');
    Route::get('sesion-drivers', [SearchController::class, 'sessionDrivers'])->name('session-drivers');
    Route::get('mail-mailers', [SearchController::class, 'mailMailers'])->name('mail-mailers');
    Route::get('mail-encryptions', [SearchController::class, 'mailEncryptions'])->name('mail-encryptions');
    Route::get('date-time-date-formats', [SearchController::class, 'dateTimeDateFormats'])->name('date-time-date-formats');
    Route::get('date-time-time-formats', [SearchController::class, 'dateTimeTimeFormats'])->name('date-time-time-formats');
    Route::get('media-media-library-media-disks', [SearchController::class, 'mediaMediaLibraryMediaDisks'])->name('media-media-library-media-disks');
    Route::get('log-viewer-date-time-formats', [SearchController::class, 'logViewerDatetimeFormats'])->name('log-viewer-date-time-formats');

    // Model || DB
    Route::get('users', [SearchController::class, 'users'])->name('users');
    Route::get('medias', [SearchController::class, 'medias'])->name('medias');
    Route::get('upload-categories', [SearchController::class, 'uploadCategories'])->name('upload-categories');

    Route::get('media-models', [SearchController::class, 'mediaModels'])->name('media-models');
    Route::get('media-collections', [SearchController::class, 'mediaCollections'])->name('media-collections');

    Route::get('upload-collections', [SearchController::class, 'uploadCollections'])->name('upload-collections');

    Route::get('product-category-tree', [SearchController::class, 'uploadCategoryTree'])->name('product-category-tree');

    // Only Auth
    Route::get('user/{slug}', [SearchController::class, 'user'])->name('user');
    Route::get('media-model/{model}/{id}', [SearchController::class, 'mediaModel'])->name('media-model');
});

Route::middleware('auth')->group(function () {
    Route::prefix('verification')->group(function () {
        Route::get('notice', [AuthController::class, 'emailVerificationNotice'])->name('verification.notice');
        Route::post('resend', [AuthController::class, 'emailVerificationResend'])->name('verification.resend');
        Route::get('verification/{id}/{hash}', [AuthController::class, 'emailVerification'])->middleware('signed')->name('verification.verify'); // Default route name
    });

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->prefix('auth-user')->name('auth-user.')->group(function () {
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('index', [AuthController::class, 'dashboard'])->name('index');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('index', [AuthController::class, 'profileIndex'])->name('index');
        Route::patch('update', [AuthController::class, 'profileUpdate'])->name('update');
    });

    Route::prefix('account')->name('account.')->group(function () {
        Route::get('index', [AuthController::class, 'accountIndex'])->name('index');
        Route::patch('update', [AuthController::class, 'accountUpdate'])->name('update');
    });
});

Route::prefix('back-office')->name('back-office.')->group(function () {

    Route::prefix('medias')->name('medias.')->group(function () {
        Route::get('/', [MediaController::class, 'index'])->name('index');
        Route::get('add', [MediaController::class, 'add'])->name('add');
        Route::get('details/{slug}', [MediaController::class, 'details'])->name('details');
        Route::get('edit/{slug}', [MediaController::class, 'edit'])->name('edit');

        Route::post('save', [MediaController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [MediaController::class, 'update'])->name('update');
        Route::delete('delete/{slug}', [MediaController::class, 'delete'])->name('delete');
    });

    Route::prefix('upload')->name('upload.')->group(function () {
        Route::get('/', [UploadController::class, 'index'])->name('index');

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [UploadController::class, 'uploadCategoryIndex'])->name('index');
            Route::get('create', [UploadController::class, 'uploadCategoryCreate'])->name('create');
            Route::get('edit/{slug}', [UploadController::class, 'uploadCategoryEdit'])->name('edit');
            Route::get('details/{slug}', [UploadController::class, 'uploadCategoryDetails'])->name('details');

            Route::post('save', [UploadController::class, 'uploadCategorySave'])->name('save');
            Route::patch('update/{slug}', [UploadController::class, 'uploadCategoryUpdate'])->name('update');
            Route::delete('delete/{slug}', [UploadController::class, 'uploadCategoryDelete'])->name('delete');
            Route::patch('active/{slug}', [UploadController::class, 'uploadCategoryActive'])->name('active');
            Route::patch('inactive/{slug}', [UploadController::class, 'uploadCategoryInactive'])->name('inactive');
        });

        Route::prefix('brands')->name('brands.')->group(function () {
            Route::get('/', [UploadController::class, 'productBrandIndex'])->name('index');
            Route::get('create', [UploadController::class, 'productBrandCreate'])->name('create');
            Route::get('edit/{slug}', [UploadController::class, 'productBrandEdit'])->name('edit');
            Route::get('details/{slug}', [UploadController::class, 'productBrandDetails'])->name('details');

            Route::post('save', [UploadController::class, 'productBrandSave'])->name('save');
            Route::patch('update/{slug}', [UploadController::class, 'productBrandUpdate'])->name('update');
            Route::delete('delete/{slug}', [UploadController::class, 'productBrandDelete'])->name('delete');
            Route::patch('active/{slug}', [UploadController::class, 'productBrandActive'])->name('active');
            Route::patch('inactive/{slug}', [UploadController::class, 'productBrandInactive'])->name('inactive');
        });
    });

    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('index', [ActivityLogController::class, 'index'])->name('index');

        Route::get('details/{slug}', [ActivityLogController::class, 'details'])->name('details');
        Route::get('{modelSlug}/show-all/{recordSlug}', [ActivityLogController::class, 'indexForModel'])->name('show-all');

        Route::delete('delete', [ActivityLogController::class, 'delete'])->name('delete');
    });

    Route::prefix('queue-monitor')->name('queue-monitor.')->middleware('auth')->group(function () {
        Route::get('/', ShowQueueMonitorController::class)->name('index');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');

        Route::get('edit/{slug}', [SettingController::class, 'settingEdit'])->name('edit');
        Route::post('save/{slug}', [SettingController::class, 'settingSave'])->name('save');

        Route::prefix('queue')->name('queue.')->group(function () {
            Route::get('start', [SettingController::class, 'queueStart'])->name('start');
            Route::get('restarted', [SettingController::class, 'queueReStart'])->name('restart');
            Route::get('clear', [SettingController::class, 'queueClear'])->name('clear');
            Route::get('flush', [SettingController::class, 'queueFlush'])->name('flush');

            Route::prefix('monitor')->name('monitor.')->group(function () {
                Route::get('stale', [SettingController::class, 'queueMonitorStale'])->name('stale');
                Route::get('purge', [SettingController::class, 'queueMonitorPurge'])->name('purge');
            });
        });

        Route::prefix('media')->name('media.')->group(function () {
            Route::get('storage-link-generate', [SettingController::class, 'storageLinkGenerate'])->name('storage-link-generate');
        });

        Route::prefix('robots-txt')->name('robots-txt.')->group(function () {
            Route::get('edit', [SettingController::class, 'robotsTxtEdit'])->name('edit');
            Route::post('save', [SettingController::class, 'robotsTxtSave'])->name('save');
        });

        Route::prefix('ads-txt')->name('ads-txt.')->group(function () {
            Route::get('edit', [SettingController::class, 'adsTxtEdit'])->name('edit');
            Route::post('save', [SettingController::class, 'adsTxtSave'])->name('save');
        });
    });
});
