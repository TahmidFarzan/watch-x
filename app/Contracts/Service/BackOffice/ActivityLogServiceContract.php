<?php

namespace App\Contracts\Service\BackOffice;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

interface ActivityLogServiceContract
{
    public function new() :ActivityLog;
    public function record($slug) :ActivityLog;
    public function lazyLoad(Request $request, ActivityLog $record): ActivityLog;
    public function search($modelSlug = null, $recordSlug = null, Request $request);
    public function delete(ActivityLog $record) :array;
}
