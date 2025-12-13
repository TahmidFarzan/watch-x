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

use App\Policies\UploadResolutionPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

use App\Observers\UploadResolutionObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[UsePolicy(UploadResolutionPolicy::class)]
#[ObservedBy([UploadResolutionObserver::class])]
class UploadResolution extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'upload_resolutions';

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
            ->useLogName('Upload Resolution')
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

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

}
