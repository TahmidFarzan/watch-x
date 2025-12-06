<?php
namespace App\Models;

use App\Observers\ThemeObserver;
use App\Policies\ThemePolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(ThemePolicy::class)]
#[ObservedBy([ThemeObserver::class])]
class Theme extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'themes';

    protected $fillable = [
        'name',
        'slug',
        "topbar_menu_id",
        "header_menu_id",
        "footer_menu_id",
        "is_active",
        'created_by_id',
    ];

    protected $hidden = [];

    protected $appends = [];

    protected $casts = [
        "is_active"  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                $mainSlug     = Str::uuid();
                $randomString = Str::random(11);
                $createdAt    = $model->created_at ?? now();
                $createdAt    = $createdAt->format('HisdmY');

                return "{$createdAt}-{$randomString}-{$mainSlug}";
            })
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
                "topbar_menu_id",
                "header_menu_id",
                "footer_menu_id",
                "is_active",
                'created_by_id',
            ])
            ->useLogName('Theme')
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

    public function topbarMenu(): belongsTo
    {
        return $this->belongsTo(Menu::class, 'topbar_menu_id');
    }

    public function headerMenu(): belongsTo
    {
        return $this->belongsTo(Menu::class, 'header_menu_id');
    }

    public function footerMenu(): belongsTo
    {
        return $this->belongsTo(Menu::class, 'footer_menu_id');
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }
}
