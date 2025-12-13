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
    public function new(): UploadDownloadLink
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
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $uploadDownloadLink->updated_by = $uploadDownloadLink->updatedBy() ?? null;

        return $uploadDownloadLink;
    }

    public function search(Request $request, Upload $upload)
    {
        $perPage = $request->input('per_page', 10);

        $query = UploadDownloadLink::query();

        if ($request->filled('created_by_id')) {
            $query->where('created_by_id', $request->input('created_by_id'));
        }

        if ($request->filled('date')) {
            $date = $request->input('date');
            $date = is_string($date) ? new \DateTime($date) : $date;
            $query->whereDate('created_at', '<=', $date);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $query->where("upload_id", $upload->id);

        return $query->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(UploadDownloadLinkRequest $request, Upload $upload, UploadDownloadLink $uploadDownloadLink): array
    {
        DB::beginTransaction();

        try {
            $isNew = empty($uploadDownloadLink->id);

            LogBatch::startBatch();

            $uploadDownloadLink->name = $request->input('name');
            $uploadDownloadLink->url = $request->input('url');
            $uploadDownloadLink->sort_url = $request->input('sort_url');

            if ($isNew) {
                $uploadDownloadLink->upload_id = $upload->id;
                $uploadDownloadLink->created_by_id = $uploadDownloadLink->created_by_id ?? Auth::id();
            }

            $uploadDownloadLink->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_download_link.save.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category save failed.', [
                'exception' => $exception,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_download_link.save.failed'),
            ];
        }
    }

    public function delete(UploadDownloadLink $uploadDownloadLink): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $uploadDownloadLink->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_download_link.delete.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category delete failed.', [
                'exception' => $exception,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_download_link.delete.failed'),
            ];
        }
    }
}
