<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

use App\Policies\UploadDownloadResolutionPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

use App\Observers\UploadDownloadResolutionObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

use Spatie\Activitylog\Models\Activity;
use Illuminate\Database\Eloquent\Relations\MorphOne;


#[UsePolicy(UploadDownloadResolutionPolicy::class)]
#[ObservedBy([UploadDownloadResolutionObserver::class])]
class UploadDownloadResolution extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'upload_download_resolutions';

    protected $fillable = [
        'name',
        'slug',
        'created_by_id',
        'brief',
    ];

    protected $hidden = [];

    protected $appends = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(255);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name',
                'slug',
                'brief',
                'updated_at',

            ])
            ->useLogName('Upload Download Resolution')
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

    public function uploads(): BelongsToMany
    {
        return $this->belongsToMany(Upload::class)->withTimestamps();
    }

    public function latestActivityLog(): MorphOne
    {
        return $this->morphOne(Activity::class, 'subject')->latestOfMany();
    }

}
