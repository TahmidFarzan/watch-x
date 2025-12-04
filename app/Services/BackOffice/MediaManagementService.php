<?php

namespace App\Services\BackOffice;

use App\Helpers\MediaHelper;
use App\Http\Requests\MediaRequest;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;
use Exception;

class MediaManagementService
{
    public function new(): Media
    {
        return new Media();
    }

    public function findBySlug(string $slug): Media
    {
        return Media::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(Media $media): Media
    {
        $media->load([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $media->updated_by = $media->updatedBy() ?? null;

        return $media;
    }

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = Media::query();

        if ($request->filled('upload')) {
            $query->where('status', 'Upload');
        }

        if ($request->filled('direct')) {
            $query->where('status', 'Direct');
        }

        if ($request->filled('collection')) {
            $query->where('collection_name', 'like', '%' . $request->input('collection_name') . '%');
        }

        if ($request->filled('media_role')) {
            $query->whereJsonContains('custom_properties->role', $request->input('media_role'));
        }

        if ($request->filled('model')) {
            $query->where('model_type', $request->input('model'));
        }

        if ($request->filled('created_by_id')) {
            $query->where('created_by_id', $request->input('created_by_id'));
        }

        if ($request->filled('date')) {
            $date = $request->input('date');
            $date = is_string($date) ? new \DateTime($date) : $date;
            $query->whereDate('created_at', '<=', $date);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        return $query->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(MediaRequest $request, Media $media, bool $isUpdate = false): array
    {
        DB::beginTransaction();

        try {
            $file = $request->file('media');

            if ($file) {
                $extension = $file->getClientOriginalExtension();
                $fileName = MediaHelper::generateMediaName($media->name, $extension, 200);

                LogBatch::startBatch();

                if ($request->input('media_type') === 'Upload') {
                    if (! $isUpdate) {
                        $media->addNullModelMedia($file)
                            ->usingName($request->input('name'))
                            ->usingFileName($fileName)
                            ->withCustomProperties([
                                'caption' => $request->input('caption'),
                                'alt' => $request->input('alt'),
                            ])
                            ->toMediaCollection();
                    }

                    if ($isUpdate) {
                        $media->copyMedia($file->getPathname())
                            ->usingName($request->input('name'))
                            ->usingFileName($fileName)
                            ->withCustomProperties([
                                'caption' => $request->input('caption'),
                                'alt' => $request->input('alt'),
                            ])
                            ->toMediaCollection($media->collection_name, $media->disk);
                    }
                }

                if ($request->input('media_type') === 'Url') {
                    $media->addDirectUrl($request->input('media_url'))
                        ->usingName($request->input('name'))
                        ->withCustomProperties([
                            'alt' => $request->input('alt'),
                            'caption' => $request->input('caption'),
                        ])
                        ->toMediaCollection();
                }

                LogBatch::endBatch();
                DB::commit();
            }

            return [
                'status' => 'success',
                'message' => __('status-messages.media_save_success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Media save failed.', [
                'exception' => $exception,
                'request_data' => $request->input(),
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.media_save_failed'),
            ];
        }
    }

    public function delete(Media $media): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $media->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.media_delete_success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Media delete failed.', [
                'exception' => $exception,
                'request_data' => $media,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.media_delete_failed'),
            ];
        }
    }
}
