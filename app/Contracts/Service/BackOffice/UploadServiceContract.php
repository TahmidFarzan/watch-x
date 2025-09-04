<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\Upload;
use Illuminate\Http\Request;
use App\Http\Requests\UploadRequest;

interface UploadServiceContract
{
    public function new(): Upload;
    public function record(string $slug): Upload;
    public function lazyLoad(Request $request, Upload $record): Upload;
    public function search(Request $request);
    public function save(UploadRequest $request, Upload $record): array;
    public function active(Upload $record): array;
    public function inactive(Upload $record): array;
    public function delete(Upload $record): array;
}
