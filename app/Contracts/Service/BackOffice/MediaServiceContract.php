<?php

namespace App\Contracts\Service\BackOffice;

use App\Http\Requests\MediaRequest;
use App\Models\Media;
use Illuminate\Http\Request;

interface MediaServiceContract
{
    public function new(): Media;
    public function record(string $slug): Media;
    public function lazyLoad(Request $request, Media $record): Media;
    public function search(Request $request);
    public function save(MediaRequest $request, Media $record, bool $updateRecord = false): array;
    public function delete(Media $record): array;
}
