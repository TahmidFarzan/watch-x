<?php

use App\Http\Controllers\AuthController;

// Auth
use App\Http\Controllers\BackOffice\ActivityLogManagementController;
use App\Http\Controllers\BackOffice\MediaManagementController;
use App\Http\Controllers\BackOffice\UserManagerController;
use App\Http\Controllers\BackOffice\SettingManagementController;
use App\Http\Controllers\BackOffice\UploadManagerController;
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
    Route::get('uploads', [SearchController::class, 'uploads'])->name('uploads');

    Route::get('media-models', [SearchController::class, 'mediaModels'])->name('media-models');
    Route::get('media-collections', [SearchController::class, 'mediaCollections'])->name('media-collections');

    Route::get('upload-types', [SearchController::class, 'uploadTypes'])->name('upload-types');

    Route::get('upload-category-tree', [SearchController::class, 'uploadCategoryTree'])->name('upload-category-tree');

    Route::get('media-model/{model}/{slugOrId}', [SearchController::class, 'mediaModel'])->name('media-model');

    Route::get('user/{slugOrId}', [SearchController::class, 'user'])->name('user');
    Route::get('upload-category/{slugOrId}', [SearchController::class, 'uploadCategory'])->name('upload-category');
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
        Route::get('/', [MediaManagementController::class, 'index'])->name('index');
        Route::get('add', [MediaManagementController::class, 'add'])->name('add');
        Route::get('details/{slug}', [MediaManagementController::class, 'details'])->name('details');
        Route::get('edit/{slug}', [MediaManagementController::class, 'edit'])->name('edit');

        Route::post('save', [MediaManagementController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [MediaManagementController::class, 'update'])->name('update');
        Route::delete('delete/{slug}', [MediaManagementController::class, 'delete'])->name('delete');
    });

    Route::prefix('upload-manager')->name('upload-manager.')->group(function () {
        Route::get('/', [UploadManagerController::class, 'index'])->name('index');

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [UploadManagerController::class, 'uploadCategoryIndex'])->name('index');
            Route::get('create', [UploadManagerController::class, 'uploadCategoryCreate'])->name('create');
            Route::get('edit/{slug}', [UploadManagerController::class, 'uploadCategoryEdit'])->name('edit');
            Route::get('details/{slug}', [UploadManagerController::class, 'uploadCategoryDetails'])->name('details');

            Route::post('save', [UploadManagerController::class, 'uploadCategorySave'])->name('save');
            Route::patch('update/{slug}', [UploadManagerController::class, 'uploadCategoryUpdate'])->name('update');
            Route::delete('delete/{slug}', [UploadManagerController::class, 'uploadCategoryDelete'])->name('delete');
            Route::patch('active/{slug}', [UploadManagerController::class, 'uploadCategoryActive'])->name('active');
            Route::patch('inactive/{slug}', [UploadManagerController::class, 'uploadCategoryInactive'])->name('inactive');
        });

        Route::prefix('uploads')->name('uploads.')->group(function () {
            Route::get('/', [UploadManagerController::class, 'uploadIndex'])->name('index');
            Route::get('create', [UploadManagerController::class, 'uploadCreate'])->name('create');
            Route::get('edit/{slug}', [UploadManagerController::class, 'uploadEdit'])->name('edit');
            Route::get('details/{slug}', [UploadManagerController::class, 'uploadDetails'])->name('details');

            Route::post('save', [UploadManagerController::class, 'uploadSave'])->name('save');
            Route::patch('update/{slug}', [UploadManagerController::class, 'uploadUpdate'])->name('update');
            Route::delete('delete/{slug}', [UploadManagerController::class, 'uploadDelete'])->name('delete');
            Route::patch('active/{slug}', [UploadManagerController::class, 'uploadActive'])->name('active');
            Route::patch('inactive/{slug}', [UploadManagerController::class, 'uploadInactive'])->name('inactive');
        });
    });

    Route::prefix('user-manager')->name('user-manager.')->group(function () {
        Route::get('/', [UserManagerController::class, 'index'])->name('index');
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserManagerController::class, 'userIndex'])->name('index');
            Route::get('create', [UserManagerController::class, 'userCreate'])->name('create');
            Route::get('edit/{slug}', [UserManagerController::class, 'userEdit'])->name('edit');
            Route::get('details/{slug}', [UserManagerController::class, 'userDetails'])->name('details');

            Route::post('save', [UserManagerController::class, 'save'])->name('userSave');
            Route::patch('update/{slug}', [UserManagerController::class, 'userUpdate'])->name('update');
            Route::delete('delete/{slug}', [UserManagerController::class, 'userDelete'])->name('delete');
            Route::patch('active/{slug}', [UserManagerController::class, 'userActive'])->name('active');
            Route::patch('inactive/{slug}', [UserManagerController::class, 'userInactive'])->name('inactive');
        });
    });

    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('index', [ActivityLogManagementController::class, 'index'])->name('index');

        Route::get('details/{slug}', [ActivityLogManagementController::class, 'details'])->name('details');
        Route::get('{modelSlug}/show-all/{recordSlug}', [ActivityLogManagementController::class, 'indexForModel'])->name('show-all');

        Route::delete('delete', [ActivityLogManagementController::class, 'delete'])->name('delete');
    });

    Route::prefix('queue-monitor')->name('queue-monitor.')->middleware('auth')->group(function () {
        Route::get('/', ShowQueueMonitorController::class)->name('index');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingManagementController::class, 'index'])->name('index');

        Route::get('edit/{slug}', [SettingManagementController::class, 'settingEdit'])->name('edit');
        Route::post('save/{slug}', [SettingManagementController::class, 'settingSave'])->name('save');

        Route::prefix('queue')->name('queue.')->group(function () {
            Route::get('start', [SettingManagementController::class, 'queueStart'])->name('start');
            Route::get('restarted', [SettingManagementController::class, 'queueReStart'])->name('restart');
            Route::get('clear', [SettingManagementController::class, 'queueClear'])->name('clear');
            Route::get('flush', [SettingManagementController::class, 'queueFlush'])->name('flush');

            Route::prefix('monitor')->name('monitor.')->group(function () {
                Route::get('stale', [SettingManagementController::class, 'queueMonitorStale'])->name('stale');
                Route::get('purge', [SettingManagementController::class, 'queueMonitorPurge'])->name('purge');
            });
        });

        Route::prefix('media')->name('media.')->group(function () {
            Route::get('storage-link-generate', [SettingManagementController::class, 'storageLinkGenerate'])->name('storage-link-generate');
        });

        Route::prefix('robots-txt')->name('robots-txt.')->group(function () {
            Route::get('edit', [SettingManagementController::class, 'robotsTxtEdit'])->name('edit');
            Route::post('save', [SettingManagementController::class, 'robotsTxtSave'])->name('save');
        });

        Route::prefix('ads-txt')->name('ads-txt.')->group(function () {
            Route::get('edit', [SettingManagementController::class, 'adsTxtEdit'])->name('edit');
            Route::post('save', [SettingManagementController::class, 'adsTxtSave'])->name('save');
        });
    });
});
