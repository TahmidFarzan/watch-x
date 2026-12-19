<?php

use App\Http\Controllers\AuthController;

// Auth
use App\Http\Controllers\BackOffice\ActivityLogController;
use App\Http\Controllers\BackOffice\GeminiAIController;
use App\Http\Controllers\BackOffice\GoogleAdsenceController;
use App\Http\Controllers\BackOffice\MenuController;
use App\Http\Controllers\BackOffice\PageController as BackOfficePageController;
use App\Http\Controllers\BackOffice\SettingController;
use App\Http\Controllers\BackOffice\UploadManagerController;
use App\Http\Controllers\BackOffice\UserController;
//
use App\Http\Controllers\FeedsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SitemapController;

// Public
use Illuminate\Support\Facades\Route;
use romanzipp\QueueMonitor\Controllers\ShowQueueMonitorController;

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
    Route::middleware(['response.cache:3600,public,300,etag'])->group(function () {
        Route::get('per-pages', [SearchController::class, 'perPages'])->name('per-pages');
        Route::get('genders', [SearchController::class, 'genders'])->name('genders');
        Route::get('religions', [SearchController::class, 'religions'])->name('religions');
        Route::get('marital-statuses', [SearchController::class, 'maritalStatuses'])->name('marital-statuses');

        Route::get('activity-log-events', [SearchController::class, 'activityLogEvents'])->name('activity-log-events');
        Route::get('activity-log-subject-types', [SearchController::class, 'activityLogSubjectTypes'])->name('activity-log-subject-types');

        Route::get('menu-item-models', [SearchController::class, 'menuItemModels'])->name('menu-item-models');

        Route::get('menu-types', [SearchController::class, 'menuTypes'])->name('menu-types');
        Route::get('user-permissions', [SearchController::class, 'userPermissions'])->name('user-permissions');
        Route::get('user-permissions-by-group', [SearchController::class, 'userPermissionsByGroup'])->name('user-permissions-by-group');

        Route::get('google-adsence-types', [SearchController::class, 'googleAdsenceTypes'])->name('google-adsence-types');
        Route::get('google-adsence-positions', [SearchController::class, 'googleAdsencePositions'])->name('google-adsence-positions');
    });

    Route::middleware('response.cache:60,public,30,etag')->group(function () {
        Route::get('users', [SearchController::class, 'users'])->name('users');

        Route::get('upload-categories', [SearchController::class, 'uploadCategories'])->name('upload-categories');
        Route::get('upload-tags', [SearchController::class, 'uploadTags'])->name('upload-tags');
        Route::get('upload-download-resolutions', [SearchController::class, 'uploadDownloadResolutions'])->name('upload-download-resolutions');
        Route::get('uploads', [SearchController::class, 'uploads'])->name('uploads');

        Route::get('upload-category-tree', [SearchController::class, 'uploadCategoryTree'])->name('upload-category-tree');
        Route::get('menu-item-tree', [SearchController::class, 'menuItemTree'])->name('menu-item-tree');
        Route::get('page-tree', [SearchController::class, 'pageTree'])->name('page-tree');

        Route::get('user-permission/{slugOrId}', [SearchController::class, 'userPermission'])->name('user-permission');
        Route::get('menu-type/{slugOrId}', [SearchController::class, 'menuType'])->name('menu-type');


        Route::get('upload-category/{slugOrId}', [SearchController::class, 'uploadCategory'])->name('upload-category');
        Route::get('upload-download-resolution/{slugOrId}', [SearchController::class, 'uploadDownloadResolution'])->name('upload-download-resolution');

    });

    Route::middleware(['response.cache:300,public,180,etag'])->get('user/{slugOrId}', [SearchController::class, 'user'])->name('user');
});

Route::middleware('auth')->group(function () {
    Route::prefix('verification')->group(function () {
        Route::get('notice', [AuthController::class, 'emailVerificationNotice'])->name('verification.notice');
        Route::post('resend', [AuthController::class, 'emailVerificationResend'])->name('verification.resend');
        Route::get('verification/{id}/{hash}', [AuthController::class, 'emailVerification'])->middleware('signed')->name('verification.verify'); // Default route name
    });

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('auth-user')->name('auth-user.')->middleware(['auth'])->group(function () {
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

Route::prefix('back-office')->name('back-office.')->middleware(['auth', 'verified'])->group(function () {
    Route::prefix('gemini')->name('gemini.')->group(function () {
        Route::prefix('upload')->name('upload.')->group(function () {
            Route::prefix('description')->name('description.')->group(function () {
                Route::post('generate', [GeminiAIController::class, 'generate'])->name('generate');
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

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('create', [UserController::class, 'create'])->name('create');
        Route::get('edit/{slug}', [UserController::class, 'edit'])->name('edit');
        Route::get('details/{slug}', [UserController::class, 'details'])->name('details');

        Route::post('save', [UserController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [UserController::class, 'update'])->name('update');
        Route::delete('delete/{slug}', [UserController::class, 'delete'])->name('delete');
        Route::patch('active/{slug}', [UserController::class, 'active'])->name('active');
        Route::patch('inactive/{slug}', [UserController::class, 'inactive'])->name('inactive');
    });

    Route::prefix('menus')->name('menus.')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('index');
        Route::get('create', [MenuController::class, 'create'])->name('create');
        Route::get('edit/{slug}', [MenuController::class, 'edit'])->name('edit');
        Route::get('details/{slug}', [MenuController::class, 'details'])->name('details');

        Route::post('save', [MenuController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [MenuController::class, 'update'])->name('update');
        Route::delete('delete/{slug}', [MenuController::class, 'delete'])->name('delete');
        Route::patch('active/{slug}', [MenuController::class, 'active'])->name('active');
        Route::patch('inactive/{slug}', [MenuController::class, 'inactive'])->name('inactive');

        Route::prefix('{menuSlug}/menu-items')->name('menu-items.')->group(function () {
            Route::get('/', [MenuController::class, 'menuItemIndex'])->name('index');
            Route::get('create', [MenuController::class, 'menuItemCreate'])->name('create');
            Route::get('edit/{slug}', [MenuController::class, 'menuItemEdit'])->name('edit');
            Route::get('details/{slug}', [MenuController::class, 'menuItemDetails'])->name('details');

            Route::post('save', [MenuController::class, 'menuItemSave'])->name('save');
            Route::patch('update/{slug}', [MenuController::class, 'menuItemUpdate'])->name('update');
            Route::delete('delete/{slug}', [MenuController::class, 'menuItemDelete'])->name('delete');
        });
    });

    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('/', [BackOfficePageController::class, 'index'])->name('index');
        Route::get('create', [BackOfficePageController::class, 'create'])->name('create');
        Route::get('edit/{slug}', [BackOfficePageController::class, 'edit'])->name('edit');
        Route::get('details/{slug}', [BackOfficePageController::class, 'details'])->name('details');

        Route::post('save', [BackOfficePageController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [BackOfficePageController::class, 'update'])->name('update');

        Route::patch('trash/{slug}', [BackOfficePageController::class, 'trash'])->name('trash');
        Route::patch('restore/{slug}', [BackOfficePageController::class, 'restore'])->name('restore');
        Route::delete('delete/{slug}', [BackOfficePageController::class, 'delete'])->name('delete');
    });

    Route::prefix('google-adsences')->name('google-adsences.')->group(function () {
        Route::get('/', [GoogleAdsenceController::class, 'index'])->name('index');
        Route::get('create', [GoogleAdsenceController::class, 'create'])->name('create');
        Route::get('edit/{slug}', [GoogleAdsenceController::class, 'edit'])->name('edit');
        Route::get('details/{slug}', [GoogleAdsenceController::class, 'details'])->name('details');

        Route::post('save', [GoogleAdsenceController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [GoogleAdsenceController::class, 'update'])->name('update');
        Route::delete('delete/{slug}', [GoogleAdsenceController::class, 'delete'])->name('delete');
    });

    Route::prefix('activity-logs')->name('activity-logs.')->middleware(['is.super.admin'])->group(function () {
        Route::get('index', [ActivityLogController::class, 'index'])->name('index');

        Route::get('details/{id}', [ActivityLogController::class, 'details'])->whereNumber('id')->name('details');
        Route::get('{modelType}/show-all/{recordId}', [ActivityLogController::class, 'indexForModel'])->whereNumber('recordId')->name('show-all');

        Route::delete('delete/{id}', [ActivityLogController::class, 'delete'])->whereNumber('id')->name('delete');
    });

    Route::prefix('queue-monitor')->name('queue-monitor.')->middleware(['is.super.admin'])->group(function () {
        Route::get('/', ShowQueueMonitorController::class)->name('index');
    });

    Route::prefix('settings')->name('settings.')->middleware(['is.super.admin'])->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');

        Route::prefix('theme')->name('theme.')->group(function () {
            Route::get('edit', [SettingController::class, 'themeSettingEdit'])->name('edit');
            Route::post('save', [SettingController::class, 'themeSettingSave'])->name('save');
        });

        Route::prefix('google-seo')->name('google-seo.')->group(function () {
            Route::get('edit', [SettingController::class, 'googleSEOEdit'])->name('edit');
            Route::post('save', [SettingController::class, 'googleSEOSave'])->name('save');
        });

        Route::prefix('google-ad')->name('google-ad.')->group(function () {
            Route::get('edit', [SettingController::class, 'googleADEdit'])->name('edit');
            Route::post('save', [SettingController::class, 'googleADSave'])->name('save');
        });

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

        Route::prefix('schedule')->name('schedule.')->group(function () {
            Route::get('start', [SettingController::class, 'scheduleStart'])->name('start');
            Route::get('stop', [SettingController::class, 'scheduleStop'])->name('stop');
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

Route::prefix('sitemaps')->name('sitemaps.')->middleware(['xml.response'])->group(function () {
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
    Route::get('themes', [SiteController::class, 'themes'])->name('themes');
    Route::get('topbar-menu-items', [SiteController::class, 'getTopbarMenuMenuItem'])->name('topbar-menu-items');
    Route::get('header-menu-items', [SiteController::class, 'getHeaderMenuMenuItem'])->name('header-menu-items');
    Route::get('footer-menu-items', [SiteController::class, 'getFooterMenuMenuItem'])->name('footer-menu-items');

    Route::prefix('menu-items/{slug}')->name('menu-items.')->group(function () {
        Route::get('sub-menu-items', [SiteController::class, 'menuItemSubMenuItems'])->name('sub-menu-items');
    });

    Route::get('google-adsences', [SiteController::class, 'getGoogleAdsence'])->name('google-adsences');
});

Route::middleware(['response.cache:300,public,180,etag'])->group(function () {
    Route::get('/', [PageController::class, 'home']);
    Route::get('home', [PageController::class, 'home'])->name('home');

    Route::prefix('home')->name('home.')->group(function () {
        Route::get('all-uploads', [PageController::class, 'homeAllUploads'])->name('all-uploads');
    });

    Route::get('search', [PageController::class, 'search'])->name('search');
    Route::get('latest', [PageController::class, 'latest'])->name('latest');

    Route::get('tags/{slug}', [PageController::class, 'uploadTagUploadsIndex'])->name('upload-tag-uploads');
    Route::get('category/{slugTree}', [PageController::class, 'uploadCategoryUploadsIndex'])->where('slugTree', '.*')->name('upload-category-uploads');

    //Route::get('upload/{slug}', [PageController::class, 'upload'])->where('slug', '.*')->name('upload');
    Route::get('{uploadCategorySlugTree}/{slug}', [PageController::class, 'upload'])
        ->where('uploadCategorySlugTree', '.*')
        ->where('slug', '[^/]+')
        ->name('upload');

    Route::get('{slugTree}', [PageController::class, 'page'])->where('slugTree', '.*')->name('page');
});

