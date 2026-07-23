<?php
namespace App\Models;

use App\Observers\UploadDownloadLinkObserver;
use App\Policies\UploadDownloadLinkPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(UploadDownloadLinkPolicy::class)]
#[ObservedBy([UploadDownloadLinkObserver::class])]
class UploadDownloadLink extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'upload_download_links';

    protected $fillable = [
        'id',
        'url',
        'slug',
        'name',
        'upload_download_resolution_id',
        "is_direct_url",
        'upload_id',
        'created_by_id',
    ];

    protected $hidden = [];

    protected $appends = [];

    protected $casts = [
        "is_direct_url" => 'boolean',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                $mainSlug     = $model->name;
                $randomString = Str::random(11);
                $createdAt    = $model->created_at ?? now();
                $createdAt    = $createdAt->format('HisdmY');
                return "{$mainSlug}-{$createdAt}-{$randomString}";
            })
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(255)
            ->allowDuplicateSlugs();
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'url',
                'slug',
                'name',
                'upload_download_resolution_id',
                "is_direct_url",
                'upload_id',
            ])
            ->useLogName('Upload Download Link')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function upload(): BelongsTo
    {
        return $this->belongsTo(Upload::class);
    }

    public function uploadDownloadResolution(): BelongsTo
    {
        return $this->belongsTo(UploadDownloadResolution::class);
    }

    public function latestActivityLog(): MorphOne
    {
        return $this->morphOne(Activity::class, 'subject')->latestOfMany();
    }
}
