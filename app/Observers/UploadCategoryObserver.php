<?php
namespace App\Observers;

use App\Models\UploadCategory;
use Illuminate\Support\Str;

class UploadCategoryObserver
{
    public function creating(UploadCategory $record): void
    {
        $this->treeUpdate($record);
    }

    public function updating(UploadCategory $record): void
    {
        $this->treeUpdate($record);
    }

    public function deleting(UploadCategory $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }

        if ($record->getMedia($record->media_collection_name)->count() > 0) {
            $record->clearMediaCollection($record->media_collection_name);
        }

        if ($record->descendants()->count() > 0) {
            $record->descendants()->delete();
        }
    }

    private function treeUpdate(UploadCategory $record){
        $name = $record->name;
        $slug = Str::slug($record->name);

        $nameTree = $name;
        $slugTree = $slug;
        if ($record->parent_id) {
            if (! $record->relationLoaded('parent')) {
                $record->load('parent');
            }
            $slugTree = "{$record->parent->slug_tree}/{$slugTree}";
            $nameTree = "{$record->parent->name_tree} - {$nameTree}";
        }
        $record->slug_tree = $slugTree;
        $record->name_tree = $nameTree;
    }
}
