<?php

namespace App\Helpers;

use App\Helpers\ArtisanCommandHelper;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class EnvEditorHelper
{
    protected static string $envPath;
    protected static string $backupPath;
    protected static ?string $lastBackupFile = null;

    protected static function init(): void
    {
        if (!isset(self::$envPath)) {
            self::$envPath = base_path('.env');
        }

        if (!isset(self::$backupPath)) {
            self::$backupPath = rtrim(storage_path('app/env-editor/'), '/') . '/';
        }

        self::ensureBackupDirectory();
    }

    protected static function ensureBackupDirectory(): void
    {
        if (!File::exists(self::$backupPath)) {
            File::makeDirectory(self::$backupPath, 0755, true);
            File::put(self::$backupPath . '.gitignore', "*\n!.gitignore");
        } else {
            $gitignorePath = self::$backupPath . '.gitignore';
            $gitignoreContent = "*\n!.gitignore";
            if (!File::exists($gitignorePath) || trim(File::get($gitignorePath)) !== trim($gitignoreContent)) {
                File::put($gitignorePath, $gitignoreContent);
            }
        }
    }

    public static function updateEnv($data): bool
    {
        self::init();

        try {
            $records = self::normalizeData($data);
            if (!File::exists(self::$envPath)) {
                return false;
            }

            $content = File::get(self::$envPath);
            $updated = 0;

            if (!self::backUpEnv()) {
                return false;
            }

            foreach ($records as $key => $value) {
                $envKey = strtoupper(trim($key));
                $envValue = self::formatValue($value);

                if (self::envExists($envKey, $content) && self::envHasChange($envKey, $envValue, $content)) {
                    $pattern = "/^{$envKey}=.*$/m";
                    $content = preg_replace($pattern, "{$envKey}={$envValue}", $content);
                    $updated++;
                }
            }

            if ($updated > 0) {
                File::put(self::$envPath, $content);
                ArtisanCommandHelper::configClearCMD();
                return true;
            }

            if (self::$lastBackupFile && File::exists(self::$lastBackupFile)) {
                File::delete(self::$lastBackupFile);
            }

            return false;
        } catch (Exception $e) {
            Log::error('EnvEditorHelper updateEnv error: ' . $e->getMessage());
            return false;
        }
    }

    public static function envExists(string $key, ?string $envContent = null): bool
    {
        self::init();

        try {
            if (!File::exists(self::$envPath)) {
                return false;
            }

            $content = $envContent ?? File::get(self::$envPath);
            return (bool)preg_match("/^{$key}=.*$/m", $content);
        } catch (Exception $e) {
            Log::error('EnvEditorHelper envExists error: ' . $e->getMessage());
            return false;
        }
    }

    public static function envHasChange(string $key, string $value, ?string $envContent = null): bool
    {
        self::init();

        try {
            if (!File::exists(self::$envPath)) {
                return true;
            }

            $content = $envContent ?? File::get(self::$envPath);
            if (preg_match("/^{$key}=(.*)$/m", $content, $matches)) {
                return trim($matches[1]) !== trim($value);
            }

            return false;
        } catch (Exception $e) {
            Log::error('EnvEditorHelper envHasChange error: ' . $e->getMessage());
            return true;
        }
    }

    public static function backUpEnv(): bool
    {
        self::init();

        try {
            if (!File::exists(self::$envPath)) {
                return false;
            }

            $filename = self::$backupPath . '.env.' . now()->format('YmdHis');
            if (File::copy(self::$envPath, $filename)) {
                self::$lastBackupFile = $filename;
                return true;
            }
            return false;
        } catch (Exception $e) {
            Log::error('EnvEditorHelper backUpEnv error: ' . $e->getMessage());
            return false;
        }
    }

    public static function restoreEnv(): bool
    {
        self::init();

        try {
            if (!app()->isLocal()) {
                return false;
            }

            $backups = collect(File::files(self::$backupPath))->sortByDesc->getCTime();
            if ($backups->isEmpty()) {
                return false;
            }

            $latest = $backups->first()->getPathname();
            $backupContent = File::get($latest);
            $currentContent = File::get(self::$envPath);
            $updated = 0;

            foreach (explode("\n", $backupContent) as $line) {
                if (strpos($line, '=') !== false) {
                    [$key, $value] = explode('=', $line, 2);
                    $key = strtoupper(trim($key));
                    $pattern = "/^{$key}=.*$/m";

                    if (preg_match($pattern, $currentContent, $matches)) {
                        if (trim($matches[0]) !== "{$key}={$value}") {
                            $currentContent = preg_replace($pattern, "{$key}={$value}", $currentContent);
                            $updated++;
                        }
                    }
                }
            }

            if ($updated > 0) {
                File::put(self::$envPath, $currentContent);
                ArtisanCommandHelper::configClearCMD();
                return true;
            }

            return false;
        } catch (Exception $e) {
            Log::error('EnvEditorHelper restoreEnv error: ' . $e->getMessage());
            return false;
        }
    }

    public static function deleteBackup(): bool
    {
        self::init();

        try {
            $backups = collect(File::files(self::$backupPath))->sortByDesc->getCTime();
            if ($backups->count() <= 1) {
                return false;
            }

            $backups->skip(1)->each(fn($file) => File::delete($file->getPathname()));
            return true;
        } catch (Exception $e) {
            Log::error('EnvEditorHelper deleteBackup error: ' . $e->getMessage());
            return false;
        }
    }

    protected static function castValue(string $value)
    {
        $lower = strtolower($value);
        if (in_array($lower, ['true', '(true)'], true)) return true;
        if (in_array($lower, ['false', '(false)'], true)) return false;
        if (in_array($lower, ['null', '(null)'], true)) return null;

        if (is_numeric($value)) {
            return strpos($value, '.') !== false ? (float)$value : (int)$value;
        }

        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            return substr($value, 1, -1);
        }

        return $value;
    }

    protected static function normalizeData($data): array
    {
        if ($data instanceof Collection) return $data->toArray();
        if (!is_array($data)) throw new \InvalidArgumentException('Data must be array or collection.');
        return $data;
    }

    protected static function formatValue($value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_null($value) || strtolower((string)$value) === 'null') {
            return 'null';
        }

        if (is_numeric($value)) {
            return (string)$value;
        }

        $value = trim((string)$value);

        if (preg_match('/\s|#|=/', $value)) {
            return '"' . addslashes($value) . '"';
        }

        return $value;
    }
}
