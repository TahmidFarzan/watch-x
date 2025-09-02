<?php

namespace App\Models;

// Laravel
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Base Model
use Spatie\Activitylog\Models\Activity as MainActivity;

// Slugable
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

// Policy
use App\Policies\ActivityLogPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(ActivityLogPolicy::class)]
class ActivityLog extends MainActivity
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'slug',
        'log_name',
        'description',
        'properties',
        'subject_id',
        'subject_type',
        'causer_id',
        'causer_type',
    ];

    protected $hidden = [
        'id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->saveSlugsTo('slug')
            ->generateSlugsFrom(function ($model) {
                $mainSlug = Str::uuid();
                $randomString = Str::random(11);
                $createdAt = $model->created_at ?? now();
                $createdAt = $createdAt->format('HisdmY'); // HourMinuteSecondDayMonthYear
                return "{$createdAt}-{$randomString}-{$mainSlug}";
            })
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(255);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
