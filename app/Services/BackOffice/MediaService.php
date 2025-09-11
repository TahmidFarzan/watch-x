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

    public function lazyLoad(Request $request, Media $record): Media{
        $record->load([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $record->updated_by = $record->updatedBy() ?? null;
        return $record;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $records = Media::query();
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("upload")) {
            $records = $records->where("status", "Upload");
        }

        if ($request->filled("direct")) {
            $records = $records->where("status", "Direct");
        }

        if ($request->filled("collection")) {
            $records = $records->where('collection_name', 'like', '%' . $request->input('collection_name') . '%');
        }

        if ($request->filled("media_role")) {
            $records = $records->whereJsonContains('custom_properties->role', $request->input('media_role'));
        }

        if ($request->filled("model")) {
            $records = $records->where('model_type', $request->input('model'));
        }

        if ($request->filled("created_by_id")) {
            $records = $records->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("date")) {
            $date   = $request->input('date');
            $date   = is_string($date) ? new \DateTime($date) : $date;
            $records = $records->whereDate("created_at", '<=', $date);
        }

        if ($request->filled("search")) {
            $records = $records->where('name', 'like', '%' . $request->input('search') . '%');
        }
        $records = $records->orderBy("id", "desc")->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(MediaRequest $request, Media $record, $updateMedia = false): array
    {
        DB::beginTransaction();
        try {
            $file = $request->file('media');

            if ($file) {
                $extension      = $file->getClientOriginalExtension();
                $fileName = MediaHelper::generateMediaName($record->name, $extension, 200);

                LogBatch::startBatch();

                if ($request->input('media_type') === 'Upload') {
                    if (! $updateMedia) {
                        $record->addNullModelMedia($file)
                            ->usingName($request->input('name'))
                            ->usingFileName($fileName)
                            ->withCustomProperties(['caption' => $request->input('caption'), 'alt' => $request->input('alt')])
                            ->toMediaCollection();
                    }

                    if ($updateMedia) {
                        $record->copyMedia($file->getPathname())
                            ->usingName($request->input('name'))
                            ->usingFileName($fileName)
                            ->withCustomProperties(['caption' => $request->input('caption'), 'alt' => $request->input('alt')])
                            ->toMediaCollection($record->collection_name, $record->disk);
                    }
                }

                if ($request->input('media_type') === 'Url') {
                    $record->addDirectUrl($request->input('media_url'))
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

    public function delete(Media $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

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
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.media_delete_failed"),
            ];
        }

        return $result;
    }
}
