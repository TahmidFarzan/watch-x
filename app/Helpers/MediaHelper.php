<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MediaHelper
{
    public const MEDIA_ROLE_DEFAULT = 'default';

    public const MEDIA_ROLE_PROFILE_IMAGE     = 'profile_image';
    public const MEDIA_ROLE_APP_LOGO_IMAGE    = 'app_logo_image';
    public const MEDIA_ROLE_APP_CPT_IMAGE     = 'app_cpt_image';
    public const MEDIA_ROLE_APP_FAVICON_IMAGE = 'app_favicon_image';
    public const MEDIA_ROLE_THUMBNAIL_IMAGE   = 'thumbnail';

    public const MEDIA_ROLE_UPLOAD_MAIN_MEDIA          = 'upload_main_media';
    public const MEDIA_ROLE_UPLOAD_EXTRA_MEDIA         = 'upload_extra_media';
    public const MEDIA_ROLE_UPLOAD_FEATURE_IMAGE = 'upload_feature_image';
    public const MEDIA_ROLE_UPLOAD_FEATURE_VIDEO = 'upload_feature_video';

    public static function mediaRoles()
    {
        return collect([
            (object) ['id' => self::MEDIA_ROLE_DEFAULT, 'name' => 'Default'],
            (object) ['id' => self::MEDIA_ROLE_PROFILE_IMAGE, 'name' => 'Profile Image'],
            (object) ['id' => self::MEDIA_ROLE_APP_LOGO_IMAGE, 'name' => 'App Logo Image'],
            (object) ['id' => self::MEDIA_ROLE_APP_CPT_IMAGE, 'name' => 'App CPT Image'],
            (object) ['id' => self::MEDIA_ROLE_APP_FAVICON_IMAGE, 'name' => 'App Favicon Image'],

            (object) ['id' => self::MEDIA_ROLE_UPLOAD_MAIN_MEDIA, 'name' => 'Upload main media'],
            (object) ['id' => self::MEDIA_ROLE_UPLOAD_EXTRA_MEDIA, 'name' => 'Upload extra media'],
            (object) ['id' => self::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE, 'name' => 'Upload feature image'],
            (object) ['id' => self::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO, 'name' => 'Upload feature video'],
        ]);
    }

    public static function generateMediaName($mediaName, $mediaExtension, $maxLength)
    {
        $mediaName = $mediaName ?? "File";
        $mediaName = Str::of($mediaName)->limit($maxLength)->__toString();

        $mediaName    = preg_replace('/[^a-z0-9]+/', '', strtolower($mediaName));
        $randomString = Str::random(5);

        $timestamp              = date('Ymdhis');
        $userId                 = Auth::check() ? '-u' . Auth::id() : '';
        $mediaNameWithExtension = "{$mediaName}-{$randomString}-{$timestamp}{$userId}.{$mediaExtension}";

        return $mediaNameWithExtension;
    }

    public static function parseAndRebuildUrl($url)
    {
        $cleanUrl = $url;
        if (! ($url == null) && (strpos($url, '?') !== false)) {
            $urlComponents = parse_url($url);
            $cleanUrl      = $urlComponents['scheme'] . '://' . $urlComponents['host'] . $urlComponents['path'];
        }
        return $cleanUrl;
    }

    public static function defaultAppMedia($mediaType = "Image", $resulation = "1:1", $mediaName = null)
    {
        $mediaUrl = self::defaultDemoMedia($mediaType, $resulation) ?? null;
        if ((strtolower($mediaType) === "image" && isset($mediaName))) {
            $replacements = ['&' => 'and', "'" => ''];

            $formatedMediaName = Str::replace(array_keys($replacements), array_values($replacements), $mediaName);
            $mediaFileName     = Str::lower(Str::slug($formatedMediaName));

            $mediaPath = "uploads/icons/app/{$mediaFileName}.png";

            $mediaPublicPath = public_path($mediaPath);

            if (file_exists($mediaPublicPath)) {
                $mediaUrl = asset($mediaPath);
            }
        }

        return $mediaUrl;
    }

    public static function defaultAuthMedia($mediaType = "Image", $resulation = "1:1", $mediaName = null)
    {
        $mediaUrl = self::defaultDemoMedia($mediaType, $resulation) ?? null;
        if ((strtolower($mediaType) === "image" && isset($mediaName))) {
            $replacements = ['&' => 'and', "'" => ''];

            $formatedMediaName = Str::replace(array_keys($replacements), array_values($replacements), $mediaName);
            $mediaFileName     = Str::lower(Str::slug($formatedMediaName));
            $mediaPath         = "uploads/icons/auth/{$mediaFileName}.png";

            $mediaPublicPath = public_path($mediaPath);

            if (file_exists($mediaPublicPath)) {
                $mediaUrl = asset($mediaPath);
            }
        }

        return $mediaUrl;
    }

    public static function defaultPlaceholderMedia($mediaType = "Image", $resulation = "1:1")
    {
        return self::defaultDemoMedia($mediaType, $resulation);
    }

    public static function defaultUploadCategoryMedia($mediaType = "Image", $resulation = "1:1", $subFolder = null, $mediaName = null)
    {
        $mediaUrl = self::defaultDemoMedia($mediaType, $resulation) ?? null;

        if (strtolower($mediaType) === "image" && isset($mediaName)) {
            $replacements = ['&' => '-', '|' => '-', "'" => ''];

            $formatedMediaName = Str::replace(array_keys($replacements), array_values($replacements), $mediaName);
            $mediaFileName     = Str::lower(Str::slug($formatedMediaName));
            $mediaPath         = "uploads/thumbnails/upload-categories/{$mediaFileName}.png";

            if ($subFolder && isset($subFolder) && ! ($subFolder == null)) {
                $formatedSubFolder = Str::replace(array_keys($replacements), array_values($replacements), $subFolder);
                $subFolder         = Str::lower(Str::slug($formatedSubFolder));
                $mediaPath         = "uploads/thumbnails/upload-categories/{$subFolder}/{$mediaFileName}.png";
            }

            $mediaPublicPath = public_path($mediaPath);

            if (file_exists($mediaPublicPath)) {
                $mediaUrl = asset($mediaPath);
            }
        }

        return $mediaUrl;
    }

    private static function defaultDemoMedia($mediaType = "File", $resulation = null)
    {
        $mediaUrl = asset('uploads/placeholders/16x9-1280x720.jpg');

        switch ($mediaType) {
            case 'Image':
                switch ($resulation) {
                    case "16:9":
                        $mediaUrl = asset('uploads/placeholders/16x9-1280x720.jpg');
                        break;

                    case "4:3":
                        $mediaUrl = asset('uploads/placeholders/4x3-400x300.jpg');
                        break;

                    case "3:4":
                        $mediaUrl = asset('uploads/placeholders/3x4-300x400.jpg');
                        break;

                    case "2:3":
                        $mediaUrl = asset('uploads/placeholders/2x3-400x600.jpg');
                        break;

                    case "3:2":
                        $mediaUrl = asset('uploads/placeholders/3x2-600x400.jpg');
                        break;

                    case "1:1":
                        $mediaUrl = asset('uploads/placeholders/1x1-512x512.jpg');
                        break;

                    case "8:1":
                        $mediaUrl = asset('uploads/placeholders/8x1-728x90.jpg');
                        break;

                    case "1:1.2":
                        $mediaUrl = asset('uploads/placeholders/1x1o2-300x250.jpg');
                        break;

                    default:
                        $mediaUrl = asset('uploads/placeholders/16x9-400x255.jpg');
                        break;
                }
                break;

            case 'Video':
                $mediaUrl = asset('uploads/videos/16x9.mp4');
                break;

            case 'Audio':
                $mediaUrl = asset('uploads/audios/mp3.mp3');
                break;

            default:
                $mediaUrl = asset('uploads/files/pdf.pdf');
                break;
        }

        return $mediaUrl;
    }
}
