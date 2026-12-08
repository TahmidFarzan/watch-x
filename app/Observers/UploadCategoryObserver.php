<?php
namespace App\Observers;

use App\Helpers\CacheHelper;
use App\Models\UploadCategory;
use Illuminate\Support\Str;
use App\Jobs\CleanupUploadCategoryRelationsJob;

class UploadCategoryObserver
{
    public function creating(UploadCategory $uploadCategory): void
    {
        $this->treeUpdate($uploadCategory);
    }

    public function updating(UploadCategory $uploadCategory): void
    {
        $this->treeUpdate($uploadCategory);
    }

    public function deleting(UploadCategory $uploadCategory): void
    {
        CleanupUploadCategoryRelationsJob::dispatchSync($uploadCategory->id);
    }



    private function treeUpdate(UploadCategory $uploadCategory){
        $name = $uploadCategory->name;
        $slug = Str::slug($uploadCategory->name);

        $nameTree = $name;
        $slugTree = $slug;
        if ($uploadCategory->parent_id) {
            if (! $uploadCategory->relationLoaded('parent')) {
                $uploadCategory->load('parent');
            }
            $slugTree = "{$uploadCategory->parent->slug_tree}/{$slugTree}";
            $nameTree = "{$uploadCategory->parent->name_tree} - {$nameTree}";
        }
        $uploadCategory->slug_tree = $slugTree;
        $uploadCategory->name_tree = $nameTree;
    }

    public function created(UploadCategory $uploadCategory): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadCategory, CacheHelper::MODEL_UPLOAD_CATEGORY);
    }

    public function updated(UploadCategory $uploadCategory): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadCategory, CacheHelper::MODEL_UPLOAD_CATEGORY);
    }

    public function deleted(UploadCategory $uploadCategory): void
    {
        CacheHelper::invalidateModelAfterCommit($uploadCategory, CacheHelper::MODEL_UPLOAD_CATEGORY, CacheHelper::MODEL_UPLOAD);
    }
}
