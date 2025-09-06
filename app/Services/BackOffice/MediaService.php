<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\MediaServiceContract;
use App\Helpers\MediaHelper;
use App\Http\Requests\MediaRequest;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;
use Exception;

class MediaService implements MediaServiceContract
{
    public function new(): Media
    {
        return new Media();
    }

    public function record($slug): Media
    {
        return Media::where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, Media $media): Media{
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
        $perPage = 10;

        $medias = Media::query();
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("upload")) {
            $medias = $medias->where("status", "Upload");
        }

        if ($request->filled("direct")) {
            $medias = $medias->where("status", "Direct");
        }

        if ($request->filled("collection")) {
            $medias = $medias->where('collection_name', 'like', '%' . $request->input('collection_name') . '%');
        }

        if ($request->filled("media_role")) {
            $medias = $medias->whereJsonContains('custom_properties->role', $request->input('media_role'));
        }

        if ($request->filled("model")) {
            $medias = $medias->where('model_type', $request->input('model'));
        }

        if ($request->filled("created_by_id")) {
            $medias = $medias->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("date")) {
            $date   = $request->input('date');
            $date   = is_string($date) ? new \DateTime($date) : $date;
            $medias = $medias->whereDate("created_at", '<=', $date);
        }

        if ($request->filled("search")) {
            $medias = $medias->where('name', 'like', '%' . $request->input('search') . '%');
        }
        $medias = $medias->orderBy("id", "desc")->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $medias;
    }

    public function save(MediaRequest $request, Media $media, $updateMedia = false): array
    {
        DB::beginTransaction();
        try {
            $mediaFile = $request->file('media');

            if ($mediaFile) {
                $extension      = $mediaFile->getClientOriginalExtension();
                $mediaFileName = MediaHelper::generateMediaName($media->name, $extension, 200);

                LogBatch::startBatch();

                if ($request->input('media_type') === 'Upload') {
                    if (! $updateMedia) {
                        $media->addNullModelMedia($mediaFile)
                            ->usingName($request->input('name'))
                            ->usingFileName($mediaFileName)
                            ->withCustomProperties(['caption' => $request->input('caption'), 'alt' => $request->input('alt')])
                            ->toMediaCollection();
                    }

                    if ($updateMedia) {
                        $media->copyMedia($mediaFile->getPathname())
                            ->usingName($request->input('name'))
                            ->usingFileName($mediaFileName)
                            ->withCustomProperties(['caption' => $request->input('caption'), 'alt' => $request->input('alt')])
                            ->toMediaCollection($media->collection_name, $media->disk);
                    }
                }

                if ($request->input('media_type') === 'Url') {
                    $media->addDirectUrl($request->input('media_url'))
                        ->usingName($request->input('name'))
                        ->withCustomProperties(["alt" => $request->input('alt'), "caption" => $request->input('caption')])
                        ->toMediaCollection();
                }

                LogBatch::endBatch();
                DB::commit();
            }

            return [
                "status"  => "success",
                "message" => __("status-messages.media_save_success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Media save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.media_save_failed"),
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
                "status"  => "success",
                "message" => __("status-messages.media_delete_success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Media delete failed.", [
                'exception'    => $ex,
                'request_data' => $media,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.media_delete_failed"),
            ];
        }

        return $result;
    }
}
