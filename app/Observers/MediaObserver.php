<?php

namespace App\Observers;

use App\Models\Media;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MediaObserver
{
    public function creating(Media $record): void
    {
        $record->created_by_id =  Auth::check() ? Auth::id() : null;
    }

    public function deleting(Media $record): void
    {
        if( !($record->media_type == "Upload") ){
            if (Storage::exists($record->getUrl())) {
                Storage::delete($record->getUrl());
            }

            foreach ($record->responsive_images as $responsiveImage) {
                if (Storage::exists($responsiveImage->getUrl())) {
                    Storage::delete($responsiveImage->getUrl());
                }
            }
        }
    }

    public function created(Media $record): void
    {
        if( !($record->media_type == "Upload") ){
            if (strpos($record->mime_type, 'image/') !== false) {
                $record->generateResponsiveImages();
            }
        }
    }
}
