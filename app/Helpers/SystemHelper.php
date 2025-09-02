<?php

namespace App\Helpers;

use Illuminate\Support\Collection;

class SystemHelper {
	public static function perPages() {
		return collect([
            (object) ['id' => "10", 'name' => "10"],
            (object) ['id' => "25", 'name' => "25"],
            (object) ['id' => "50", 'name' => "50"],
            (object) ['id' => "100", 'name' => "100"],
        ]);
	}

    public static function genders(){
        return collect([
            (object) ['id' => 'Male', 'name' => 'Male'],
            (object) ['id' => 'Female', 'name' => 'Female'],
            (object) ['id' => 'Other', 'name' => 'Other'],
        ]);
    }

    public static function religions(){
        return collect([
            (object) ['id' => 'Islam', 'name' => 'Islam'],
            (object) ['id' => 'Hindu', 'name' => 'Hindu'],
            (object) ['id' => 'Chistian', 'name' => 'Chistian'],
            (object) ['id' => 'Other', 'name' => 'Other'],
        ]);
    }

    public static function maritalStatuses(){
        return collect([
            (object) ['id' => 'Single', 'name' => 'Single'],
            (object) ['id' => 'Married', 'name' => 'Married'],
            (object) ['id' => 'Divorce', 'name' => 'Divorce'],
            (object) ['id' => 'Separated', 'name' => 'Separated'],
            (object) ['id' => 'Other', 'name' => 'Other'],
        ]);
    }

    public static function activityLogEvents()
    {
        return collect([
            (object) ['id' => 'Created', 'name' => 'Created'],
            (object) ['id' => 'Updated', 'name' => 'Updated'],
            (object) ['id' => 'Deleted', 'name' => 'Deleted'],
            (object) ['id' => 'Trashed', 'name' => 'Trashed'],
            (object) ['id' => 'Restored', 'name' => 'Restored'],
        ]);
    }

    public static function activityLogSubjectTypes()
    {
        return collect([
            (object) ['id' => 'User', 'name' => 'User'],
            (object) ['id' => 'UserRole', 'name' => 'User role'],
            (object) ['id' => 'Media', 'name' => 'Media'],
        ]);
    }

    public static function appEnvironments()
    {
        return collect([
            (object) ['id' => 'production', 'name' => 'Production'],
            (object) ['id' => 'local', 'name' => 'Local'],
        ]);
    }

    public static function sessionDrivers()
    {
        return collect([
            (object) ['id' => 'database', 'name' => 'Database'],
            (object) ['id' => 'file', 'name' => 'File'],
            (object) ['id' => 'cookie', 'name' => 'Cookie'],
            (object) ['id' => 'memcached', 'name' => 'Memcached'],
            (object) ['id' => 'redis', 'name' => 'Redis'],
            (object) ['id' => 'array', 'name' => 'Array'],
        ]);
    }

    public static function mailMailers()
    {
        return collect([
            (object) ['id' => 'smtp', 'name' => 'SMTP'],
        ]);
    }

    public static function mailEncryptions()
    {
        return collect([
            (object) ['id' => 'STARTTLS', 'name' => 'STARTTLS'],
            (object) ['id' => 'tls', 'name' => 'Tls'],
            (object) ['id' => 'ssl', 'name' => 'SSl'],
        ]);
    }

    public static function dateTimeDateFormats()
    {
        return collect([
            (object) ['id' => 'd-M-Y', 'name' => '12-Dec-2025'],
            (object) ['id' => 'Y-M-D', 'name' => '2025-Dec-12'],
        ]);
    }

    public static function dateTimeTimeFormats()
    {
        return collect([
            (object) ['id' => 'g:i:s a', 'name' => '11:30:30 am'],
            (object) ['id' => 'g:i:s A', 'name' => '11:30:30 AM'],
        ]);
    }

    public static function mediaMediaLibraryMediaDisks()
    {
        return collect([
            (object) ['id' => 'public', 'name' => 'Public'],
            (object) ['id' => 's3', 'name' => 'AWS'],
        ]);
    }

    public static function logViewerDatetimeFormats()
    {
        return collect([
            (object) ['id' => 'd-m-Y H:i:s', 'name' => '24-12-2025 11:30:30'],
            (object) ['id' => 'd-M-Y H:i:s', 'name' => '24-Dec-2025 11:30:30'],
        ]);
    }

    public static function uploadCollections()
    {
        return collect([
            (object) ['id' => 'Document', 'name' => 'Document'],
            (object) ['id' => 'Image', 'name' => 'Image'],
            (object) ['id' => 'Video', 'name' => 'Video'],
            (object) ['id' => 'Application', 'name' => 'Application'],
        ]);
    }
}
