<?php

use App\Http\Controllers\AuthController;

// Auth
use App\Http\Controllers\BackOffice\ActivityLogManagementController;
use App\Http\Controllers\BackOffice\MenuManagementController;
use App\Http\Controllers\BackOffice\GeminiAIController;
use App\Http\Controllers\BackOffice\SettingManagementController;
use App\Http\Controllers\BackOffice\ThemeManagementController;
use App\Http\Controllers\BackOffice\UploadManagerController;
use App\Http\Controllers\BackOffice\UserManagerController;
use App\Http\Controllers\FeedsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SitemapController;

// Public
use Illuminate\Support\Facades\Route;
use romanzipp\QueueMonitor\Controllers\ShowQueueMonitorController;

Route::prefix('sitemaps')->name('sitemaps.')->group(function () {
    Route::get('index.xml', [SitemapController::class, 'index'])->name('index');
    Route::get('upload-categories.xml', [SitemapController::class, 'uploadCategories'])->name('upload-categories');
    Route::get('upload-tags.xml', [SitemapController::class, 'uploadTags'])->name('upload-tags');

    Route::get('uploads.xml', [SitemapController::class, 'uploads'])->name('uploads');
    Route::get('latest-uploads.xml', [SitemapController::class, 'latestUploads'])->name('latest-uploads');
});

Route::prefix('feeds')->name('feeds.')->group(function () {
    Route::prefix('{feedType}')->group(function () {
        Route::prefix('upload-categories')->name('upload-categories.')->group(function () {
            Route::get('{slug}/uploads', [FeedsController::class, 'uploadCategoryUploads'])->name('uploads');
        });

        Route::prefix('upload-tags')->name('upload-tags.')->group(function () {
            Route::get('{slug}/uploads', [FeedsController::class, 'uploadTagUploads'])->name('uploads');
        });

        Route::get('uploads', [FeedsController::class, 'uploads'])->name('uploads');
        Route::get('latest-uploads', [FeedsController::class, 'latestUploads'])->name('latest-uploads');
    });
});

Route::prefix('site')->name('site.')->group(function () {
    Route::get('theme', [SiteController::class, 'theme'])->name('theme');
    Route::get('nav-menus', [SiteController::class, 'navMenus'])->name('nav-menus');
    Route::get('nav-menu-tree', [SiteController::class, 'navMenuTree'])->name('nav-menu-tree');
});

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
    Route::middleware('cache.headers:public;max_age=3600')->group(function () {
        Route::get('per-pages', [SearchController::class, 'perPages'])->name('per-pages');
        Route::get('genders', [SearchController::class, 'genders'])->name('genders');
        Route::get('religions', [SearchController::class, 'religions'])->name('religions');
        Route::get('marital-statuses', [SearchController::class, 'maritalStatuses'])->name('marital-statuses');

        Route::get('activity-log-events', [SearchController::class, 'activityLogEvents'])->name('activity-log-events');
        Route::get('activity-log-subject-types', [SearchController::class, 'activityLogSubjectTypes'])->name('activity-log-subject-types');

        Route::get('menu-models', [SearchController::class, 'menuModels'])->name('menu-models');
        Route::get('record-statuses', [SearchController::class, 'recordStatuses'])->name('record-statuses');
    });

    Route::middleware('cache.headers:public;max_age=60')->group(function () {
        Route::get('users', [SearchController::class, 'users'])->name('users');

        Route::get('upload-categories', [SearchController::class, 'uploadCategories'])->name('upload-categories');
        Route::get('upload-tags', [SearchController::class, 'uploadTags'])->name('upload-tags');
        Route::get('upload-download-resolutions', [SearchController::class, 'uploadDownloadResolutions'])->name('upload-download-resolutions');
        Route::get('uploads', [SearchController::class, 'uploads'])->name('uploads');

        Route::get('upload-category-tree', [SearchController::class, 'uploadCategoryTree'])->name('upload-category-tree');
        Route::get('menu-item-tree', [SearchController::class, 'menuItemTree'])->name('menu-item-tree');

        Route::get('upload-category/{slugOrId}', [SearchController::class, 'uploadCategory'])->name('upload-category');
        Route::get('upload-download-resolution/{slugOrId}', [SearchController::class, 'uploadDownloadResolution'])->name('upload-download-resolution');
    });

    Route::middleware(['cache.headers:private;max_age=60'])->get('user/{slugOrId}', [SearchController::class, 'user'])->name('user');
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
    Route::prefix('gemini')->name('gemini.')->group(function () {
        Route::prefix('upload')->name('upload.')->group(function () {
            Route::prefix('description')->name('description.')->group(function () {
                Route::post('generate', [GeminiAIController::class, 'generate'] )->name('generate');
            });
        });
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

        Route::prefix('tags')->name('tags.')->group(function () {
            Route::get('/', [UploadManagerController::class, 'uploadTagIndex'])->name('index');
            Route::get('create', [UploadManagerController::class, 'uploadTagCreate'])->name('create');
            Route::get('edit/{slug}', [UploadManagerController::class, 'uploadTagEdit'])->name('edit');
            Route::get('details/{slug}', [UploadManagerController::class, 'uploadTagDetails'])->name('details');

            Route::post('save', [UploadManagerController::class, 'uploadTagSave'])->name('save');
            Route::patch('update/{slug}', [UploadManagerController::class, 'uploadTagUpdate'])->name('update');
            Route::delete('delete/{slug}', [UploadManagerController::class, 'uploadTagDelete'])->name('delete');
            Route::patch('active/{slug}', [UploadManagerController::class, 'uploadTagActive'])->name('active');
            Route::patch('inactive/{slug}', [UploadManagerController::class, 'uploadTagInactive'])->name('inactive');
        });

        Route::prefix('download-resolutions')->name('download-resolutions.')->group(function () {
            Route::get('/', [UploadManagerController::class, 'uploadDownloadResolutionIndex'])->name('index');
            Route::get('create', [UploadManagerController::class, 'uploadDownloadResolutionCreate'])->name('create');
            Route::get('edit/{slug}', [UploadManagerController::class, 'uploadDownloadResolutionEdit'])->name('edit');
            Route::get('details/{slug}', [UploadManagerController::class, 'uploadDownloadResolutionDetails'])->name('details');

            Route::post('save', [UploadManagerController::class, 'uploadDownloadResolutionSave'])->name('save');
            Route::patch('update/{slug}', [UploadManagerController::class, 'uploadDownloadResolutionUpdate'])->name('update');
            Route::delete('delete/{slug}', [UploadManagerController::class, 'uploadDownloadResolutionDelete'])->name('delete');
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

            Route::prefix('{uploadSlug}/download-links')->name('download-links.')->group(function () {
                Route::get('/', [UploadManagerController::class, 'uploadDownloadLinkIndex'])->name('index');
                Route::get('create', [UploadManagerController::class, 'uploadDownloadLinkCreate'])->name('create');
                Route::get('edit/{slug}', [UploadManagerController::class, 'uploadDownloadLinkEdit'])->name('edit');
                Route::get('details/{slug}', [UploadManagerController::class, 'uploadDownloadLinkDetails'])->name('details');

                Route::post('save', [UploadManagerController::class, 'uploadDownloadLinkSave'])->name('save');
                Route::patch('update/{slug}', [UploadManagerController::class, 'uploadDownloadLinkUpdate'])->name('update');
                Route::delete('delete/{slug}', [UploadManagerController::class, 'uploadDownloadLinkDelete'])->name('delete');
            });
        });
    });

    Route::prefix('user-manager')->name('user-manager.')->group(function () {
        Route::get('/', [UserManagerController::class, 'index'])->name('index');
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserManagerController::class, 'userIndex'])->name('index');
            Route::get('create', [UserManagerController::class, 'userCreate'])->name('create');
            Route::get('edit/{slug}', [UserManagerController::class, 'userEdit'])->name('edit');
            Route::get('details/{slug}', [UserManagerController::class, 'userDetails'])->name('details');

            Route::post('save', [UserManagerController::class, 'userSave'])->name('save');
            Route::patch('update/{slug}', [UserManagerController::class, 'userUpdate'])->name('update');
            Route::delete('delete/{slug}', [UserManagerController::class, 'userDelete'])->name('delete');
            Route::patch('active/{slug}', [UserManagerController::class, 'userActive'])->name('active');
            Route::patch('inactive/{slug}', [UserManagerController::class, 'userInactive'])->name('inactive');
        });
    });

    Route::prefix('menus')->name('menus.')->group(function () {
        Route::get('/', [MenuManagementController::class, 'index'])->name('index');
        Route::get('create', [MenuManagementController::class, 'create'])->name('create');
        Route::get('edit/{slug}', [MenuManagementController::class, 'edit'])->name('edit');
        Route::get('details/{slug}', [MenuManagementController::class, 'details'])->name('details');

        Route::post('save', [MenuManagementController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [MenuManagementController::class, 'update'])->name('update');
        Route::delete('delete/{slug}', [MenuManagementController::class, 'delete'])->name('delete');
        Route::patch('active/{slug}', [MenuManagementController::class, 'active'])->name('active');
        Route::patch('inactive/{slug}', [MenuManagementController::class, 'inactive'])->name('inactive');

        Route::prefix('{menuSlug}/menu-items')->name('menu-items.')->group(function () {
            Route::get('/', [MenuManagementController::class, 'menuItemIndex'])->name('index');
            Route::get('create', [MenuManagementController::class, 'menuItemCreate'])->name('create');
            Route::get('edit/{slug}', [MenuManagementController::class, 'menuItemEdit'])->name('edit');
            Route::get('details/{slug}', [MenuManagementController::class, 'menuItemDetails'])->name('details');

            Route::post('save', [MenuManagementController::class, 'menuItemSave'])->name('save');
            Route::patch('update/{slug}', [MenuManagementController::class, 'menuItemUpdate'])->name('update');
            Route::delete('delete/{slug}', [MenuManagementController::class, 'menuItemDelete'])->name('delete');
        });
    });

    Route::prefix('themes')->name('themes.')->group(function () {
        Route::get('/', [ThemeManagementController::class, 'index'])->name('index');
        Route::get('create', [ThemeManagementController::class, 'create'])->name('create');
        Route::get('edit/{slug}', [ThemeManagementController::class, 'edit'])->name('edit');
        Route::get('details/{slug}', [ThemeManagementController::class, 'details'])->name('details');

        Route::post('save', [ThemeManagementController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [ThemeManagementController::class, 'update'])->name('update');
        Route::patch('active/{slug}', [ThemeManagementController::class, 'active'])->name('active');
        Route::patch('inactive/{slug}', [ThemeManagementController::class, 'inactive'])->name('inactive');
    });

    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('index', [ActivityLogManagementController::class, 'index'])->name('index');

        Route::get('details/{slug}', [ActivityLogManagementController::class, 'details'])->name('details');
        Route::get('{modelSlug}/show-all/{recordSlug}', [ActivityLogManagementController::class, 'indexForModel'])->name('show-all');

        Route::delete('delete/{slug}', [ActivityLogManagementController::class, 'delete'])->name('delete');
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

        Route::prefix('schedule')->name('schedule.')->group(function () {
            Route::get('start', [SettingManagementController::class, 'scheduleStart'])->name('start');
            Route::get('stop', [SettingManagementController::class, 'scheduleStop'])->name('stop');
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

Route::get('/', [PageController::class, 'home']);
Route::get('home', [PageController::class, 'home'])->name('home');
Route::get('search', [PageController::class, 'search'])->name('search');

Route::get('tags/{slug}', [PageController::class, 'uploadTagUploadsIndex'])->name('upload-tag-uploads');
Route::get('category/{slugTree}', [PageController::class, 'uploadCategoryUploadsIndex'])->where('slugTree', '.*')->name('upload-category-uploads');

Route::get('{slug}', [PageController::class, 'upload'])->name('upload');
