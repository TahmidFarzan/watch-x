<?php
namespace App\Services\BackOffice;

use App\Http\Requests\UploadDownloadLinkRequest;
use App\Models\Upload;
use App\Models\UploadDownloadLink;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UploadDownloadLinkManagementService
{
    public function new (): UploadDownloadLink
    {
        return new UploadDownloadLink();
    }

    public function findBySlug(Upload $upload, string $slug): UploadDownloadLink
    {
        return $upload->uploadDownloadLinks()->where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(UploadDownloadLink $uploadDownloadLink): UploadDownloadLink
    {
        $uploadDownloadLink->load([
            'upload',
            'createdBy',
            "uploadDownloadResolution",
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $uploadDownloadLink->updated_by = $uploadDownloadLink->updatedBy() ?? null;

        return $uploadDownloadLink;
    }

    public function search(Request $request, Upload $upload)
    {
        $perPage = $request->input('per_page', 10);

        $query = UploadDownloadLink::query()->with("uploadDownloadResolution");

        if ($request->filled('created_by_id')) {
            $query->where('created_by_id', $request->input('created_by_id'));
        }

        if ($request->filled('upload_download_resolution_id')) {
            $query->where('upload_download_resolution_id', $request->input('upload_download_resolution_id'));
        }

        if ($request->filled('date')) {
            $date = $request->input('date');
            $date = is_string($date) ? new \DateTime($date) : $date;
            $query->whereDate('created_at', '<=', $date);
        }

        $query->where("upload_id", $upload->id);

        return $query->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(UploadDownloadLinkRequest $request, Upload $upload, UploadDownloadLink $uploadDownloadLink): array
    {
        try {

            $isNew = empty($uploadDownloadLink->id);
            DB::transaction(function () use ($request, $upload, $uploadDownloadLink, $isNew) {

                LogBatch::startBatch();

                $uploadDownloadLink->name                          = $request->input('name');
                $uploadDownloadLink->url                           = $request->input('url');
                $uploadDownloadLink->is_direct_url                 = $request->boolean('is_direct_url', true);
                $uploadDownloadLink->upload_download_resolution_id = $request->input('upload_download_resolution_id');

                if ($isNew) {
                    $uploadDownloadLink->upload_id     = $upload->id;
                    $uploadDownloadLink->created_by_id = $uploadDownloadLink->created_by_id ?? Auth::id();
                }

                $uploadDownloadLink->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_download_link.save.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload Category save failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_download_link.save.failed'),
            ];
        }
    }

    public function delete(UploadDownloadLink $uploadDownloadLink): array
    {
        try {

            DB::transaction(function () use ($uploadDownloadLink) {
                LogBatch::startBatch();

                $uploadDownloadLink->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_download_link.delete.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload Category delete failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_download_link.delete.failed'),
            ];
        }
    }
}
