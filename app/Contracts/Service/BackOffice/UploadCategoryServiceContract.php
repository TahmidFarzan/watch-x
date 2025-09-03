<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\UploadCategory;
use Illuminate\Http\Request;
use App\Http\Requests\UploadCategoryRequest;

interface UploadCategoryServiceContract
{
    public function treeById(int $id): array;
    public function new(): UploadCategory;
    public function record(string $slug): UploadCategory;
    public function lazyLoad(Request $request, UploadCategory $record): UploadCategory;
    public function search(Request $request);
    public function save(UploadCategoryRequest $request, UploadCategory $record): array;
    public function active(UploadCategory $record): array;
    public function inactive(UploadCategory $record): array;
    public function delete(UploadCategory $record): array;
}
