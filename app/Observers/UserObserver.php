<?php

namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Models\User;

class UserObserver
{
    public function forceDeleted(User $user): void
    {
        CacheHelper::invalidateModelAfterCommit(
            $user,
            CacheHelper::MODEL_PAGE,
            CacheHelper::MODEL_UPLOAD,
            CacheHelper::MODEL_UPLOAD_CATEGORY,
            CacheHelper::MODEL_UPLOAD_TAG,
            CacheHelper::MODEL_UPLOAD_DOWNLOAD_LINK,
            CacheHelper::MODEL_UPLOAD_DOWNLOAD_RESOLUTION,
            CacheHelper::MODEL_MENU,
            CacheHelper::MODEL_MENU_ITEM,
            CacheHelper::MODEL_GOOGLE_ADSENCE
        );
    }
}
