<?php

namespace App\Services\BackOffice;

use App\Http\Requests\UploadServerRequest;
use App\Models\Upload;
use App\Models\UploadServer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UploadServerManagementService
{
    public function new(): UploadServer
    {
        return new UploadServer();
    }

    public function findBySlug(Upload $upload, string $slug): UploadServer
    {
        return $upload->uploadServers()->where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(UploadServer $uploadServer): UploadServer
    {
        $uploadServer->load([
            'upload',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $uploadServer->updated_by = $uploadServer->updatedBy() ?? null;

        return $uploadServer;
    }

    public function search(Request $request, Upload $upload)
    {
        $perPage = $request->input('per_page', 10);

        $query = UploadServer::query();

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

    public function save(UploadServerRequest $request, Upload $upload, UploadServer $uploadServer): array
    {
        DB::beginTransaction();

        try {
            $isNew = empty($uploadServer->id);

            LogBatch::startBatch();

            $uploadServer->name = $request->input('name');
            $uploadServer->url = $request->input('url');
            $uploadServer->sort_url = $request->input('sort_url');

            if ($isNew) {
                $uploadServer->upload_id = $upload->id;
                $uploadServer->created_by_id = $uploadServer->created_by_id ?? Auth::id();
            }

            $uploadServer->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_server.save.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category save failed.', [
                'exception' => $exception,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_server.save.failed'),
            ];
        }
    }

    public function delete(UploadServer $uploadServer): array
    {
        DB::beginTransaction();

        try {
            LogBatch::startBatch();

            $uploadServer->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                'status' => 'success',
                'message' => __('status-messages.upload_server.delete.success'),
            ];
        } catch (Exception $exception) {
            DB::rollback();

            Log::error('Upload Category delete failed.', [
                'exception' => $exception,
            ]);

            return [
                'status' => 'error',
                'message' => __('status-messages.upload_server.delete.failed'),
            ];
        }
    }
}
