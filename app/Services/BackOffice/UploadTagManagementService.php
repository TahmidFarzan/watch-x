<?php
namespace App\Services\BackOffice;

use App\Helpers\TagifyHelper;
use App\Http\Requests\UploadTagRequest;
use App\Models\UploadTag;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UploadTagManagementService
{
    public function new (): UploadTag
    {
        return new UploadTag();
    }

    public function findBySlug(string $slug): UploadTag
    {
        return UploadTag::where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(UploadTag $uploadTag): UploadTag
    {
        $uploadTag->load([
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);

        $uploadTag->updated_by = $uploadTag->updatedBy() ?? null;

        return $uploadTag;
    }

    public function search(Request $request): LengthAwarePaginator
    {
        $perPage = 10;

        $query = UploadTag::query();

        if ($request->filled('per_page')) {
            $perPage = (int) $request->input('per_page', $perPage);
        }

        if ($request->filled('is_active') && $request->boolean('is_active') == true) {
            $query->where('is_active', true);
        }

        if ($request->filled('is_active') && $request->boolean('is_active') == false) {
            $query->where('is_active', false);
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
            $search = $request->input('search');

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('brief', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('seo_brief', 'like', '%' . $search . '%')
                    ->orWhere('seo_description', 'like', '%' . $search . '%')
                    ->orWhere('seo_title', 'like', '%' . $search . '%');
            });
        }

        return $query
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(UploadTagRequest $request, UploadTag $uploadTag): array
    {
        try {
            $isNew = ! isset($uploadTag->id);

            DB::transaction(function () use ($request, $uploadTag, $isNew) {

                LogBatch::startBatch();

                $uploadTag->name         = $request->input('name');
                $uploadTag->is_active    = $request->boolean('is_active');
                $uploadTag->description  = $request->input('description');
                $uploadTag->brief        = $request->input('brief');
                $uploadTag->seo_title    = $request->input('seo_title') ?? $request->input('name');
                $uploadTag->seo_brief    = $request->input('seo_brief') ?? $request->input('brief');
                $uploadTag->seo_keywords = $request->input('seo_keywords')
                    ? TagifyHelper::dataStringFormatFull($request->input('seo_keywords'))
                    : null;

                if ($isNew) {
                    $uploadTag->created_by_id = $uploadTag->created_by_id ?? Auth::id();
                }

                $uploadTag->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_tag.save.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload tag save failed.', [
                'exception'    => $exception,
                'request_data' => $request->input(),
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_tag.save.failed'),
            ];
        }
    }

    public function active(UploadTag $uploadTag): array
    {
        try {

            DB::transaction(function () use ($uploadTag) {
                LogBatch::startBatch();

                $uploadTag->is_active = true;
                $uploadTag->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_tag.active.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload tag active failed.', [
                'exception'    => $exception,
                'request_data' => $uploadTag,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_tag.active.failed'),
            ];
        }
    }

    public function inactive(UploadTag $uploadTag): array
    {
        try {

            DB::transaction(function () use ($uploadTag) {
                LogBatch::startBatch();

                $uploadTag->is_active = false;
                $uploadTag->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_tag.inactive.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload tag inactive failed.', [
                'exception'    => $exception,
                'request_data' => $uploadTag,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_tag.inactive.failed'),
            ];
        }
    }

    public function delete(UploadTag $uploadTag): array
    {

        try {

            DB::transaction(function () use ($uploadTag) {
                LogBatch::startBatch();

                $uploadTag->delete();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.upload_tag.delete.success'),
            ];
        } catch (Exception $exception) {

            Log::error('Upload tag delete failed.', [
                'exception'    => $exception,
                'request_data' => $uploadTag,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.upload_tag.delete.failed'),
            ];
        }
    }
}
