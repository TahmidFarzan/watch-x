<?php

namespace App\Helpers;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use JsonSerializable;
use Stringable;

class CacheHelper
{
    public const MODEL_GOOGLE_ADSENCE = 'google-adsence';
    public const MODEL_MENU = 'menu';
    public const MODEL_MENU_ITEM = 'menu-item';
    public const MODEL_MENU_TYPE = 'menu-type';
    public const MODEL_PAGE = 'page';
    public const MODEL_SETTING = 'setting';
    public const MODEL_UPLOAD = 'upload';
    public const MODEL_UPLOAD_CATEGORY = 'upload-category';
    public const MODEL_UPLOAD_TAG = 'upload-tag';
    public const MODEL_UPLOAD_DOWNLOAD_LINK = 'upload-download-link';
    public const MODEL_UPLOAD_DOWNLOAD_RESOLUTION = 'upload-download-resolution';

    public const SCOPE_FEED = 'feed';
    public const SCOPE_HOME = 'home';
    public const SCOPE_LAYOUT = 'layout';
    public const SCOPE_PAGE = 'public-page';
    public const SCOPE_SITEMAP = 'sitemap';
    public const SCOPE_UPLOAD_FILTER = 'upload-filter';

    public static function key(string $scope, string $entity, string $action, mixed $identity = null, array $params = []): string
    {
        $segments = [
            self::normalizeSegment($scope),
            self::normalizeSegment($entity),
            self::normalizeSegment($action),
        ];

        if ($identity !== null) {
            $segments[] = self::normalizeIdentity($identity);
        }

        if ($params !== []) {
            $segments[] = self::hash($params);
        }

        return implode(':', $segments);
    }

    public static function tags(string ...$tags): array
    {
        return array_values(array_unique(array_filter(array_map(self::entityTag(...), $tags), 'strlen')));
    }

    public static function entityTag(string $entity): string
    {
        return self::normalizeSegment($entity);
    }

    public static function scopeEntityTags(string $scope, string $entity, string ...$dependencies): array
    {
        return self::tags($entity, $scope, ...$dependencies);
    }

    public static function requestFingerprint(?Request $request): array
    {
        $input = $request?->except('_token') ?? [];
        ksort($input, SORT_STRING);

        return array_map(self::normalizeParams(...), $input);
    }

    public static function hash(mixed $value): string
    {
        return hash('sha256', json_encode(
            self::normalizeParams($value),
            JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        ));
    }

    private static function normalizeIdentity(mixed $identity): string
    {
        if ($identity instanceof Model) {
            $identity = $identity->getKey();
        } elseif ($identity instanceof Stringable) {
            $identity = (string) $identity;
        }

        if (is_int($identity) || (
            is_string($identity)
            && preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $identity)
            && ! preg_match('/\A[a-f0-9]{64}\z/', $identity)
        )) {
            return (string) $identity;
        }

        return '~' . self::hash($identity);
    }

    private static function normalizeParams(mixed $value): mixed
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d\\TH:i:s.uP');
        }

        if ($value instanceof JsonSerializable) {
            $value = $value->jsonSerialize();
        }

        if (is_object($value)) {
            $properties = get_object_vars($value);
            ksort($properties, SORT_STRING);

            return (object) array_map(self::normalizeParams(...), $properties);
        }

        if (! is_array($value)) {
            return $value;
        }

        if (array_is_list($value)) {
            return array_map(self::normalizeParams(...), $value);
        }

        ksort($value, SORT_STRING);

        return (object) array_map(self::normalizeParams(...), $value);
    }

    private static function normalizeSegment(string $segment): string
    {
        return Str::slug($segment);
    }

    public static function canUseTags(): bool
    {
        return config('cache.enable') && Cache::supportsTags();
    }

    public static function getCachedData(string $key, array $tags): mixed
    {
        if (! self::canUseTags()) {
            return null;
        }

        $key = self::hash($key);

        return config('cache.default') === 'array'
            ? Cache::tags($tags)->get($key)
            : CacheServerHelper::getCachedData($key, $tags);
    }

    public static function cachedData(string $key, mixed $data, ?int $ttl, array $tags): void
    {
        if (! self::canUseTags()) {
            return;
        }

        $key = self::hash($key);

        if (config('cache.default') === 'array') {
            Cache::tags($tags)->put($key, $data, $ttl > 0 ? $ttl : CacheServerHelper::oneDayInSecond);
        } else {
            CacheServerHelper::cachedData($key, $data, $ttl, $tags);
        }
    }

    public static function clearCachedByTag(string ...$tags): void
    {
        $tags = self::tags(...$tags);

        if ($tags === [] || ! self::canUseTags()) {
            return;
        }

        if (config('cache.default') === 'array') {
            Cache::tags($tags)->flush();
        } else {
            CacheServerHelper::clearCachedByTag($tags);
        }
    }

    public static function invalidateModelAfterCommit(Model $model, string ...$entities): void
    {
        if (self::canUseTags()) {
            $model->getConnection()->afterCommit(fn () => self::clearCachedByTag(...$entities));
        }
    }
}
