<?php
namespace App\Services\BackOffice;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UserManagementService
{
    public function new (): User
    {
        return new User();
    }

    public function findBySlug(string $slug): User
    {
        return User::where('slug', $slug)->firstOrFail();
    }

    public function findTrashedBySlug(string $slug): User
    {
        return User::onlyTrashed()->where('slug', $slug)->firstOrFail();
    }

    public function findWithTrashedBySlug(string $slug): User
    {
        return User::withTrashed()->where('slug', $slug)->firstOrFail();
    }

    public function loadRelations(User $user): User
    {
        $user->load([
            'createdBy',
            'activities' => fn($query) => $query->latest(),
            'activities.causer',
        ]);

        $user->updatedBy = $user->updatedBy() ?? null;

        return $user;
    }

    public function search(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = User::withTrashed();

        if ($request->filled('is_active') && $request->boolean('is_active') == true) {
            $query->whereNull('deleted_at');
        }

        if ($request->filled('is_active') && $request->boolean('is_active') == false) {
            $query->whereNotNull('deleted_at');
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

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        return $query->whereNot('id', Auth::id())
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->all());
    }

    public function save(UserRequest $request, User $user): array
    {
        DB::beginTransaction();

        try {
            $isNew = empty($user->id);

            DB::transaction(function () use ($request, $user, $isNew) {
                LogBatch::startBatch();

                $user->name              = $request->input('name');
                $user->email             = $request->input('email');
                $user->birth_date        = $request->input('birth_date');
                $user->gender            = $request->input('gender');
                $user->religion          = $request->input('religion');
                $user->marital_status    = $request->input('marital_status');
                $user->mobile            = $request->input('mobile');
                $user->email_verified_at = null;
                $user->profession        = $request->input('profession');
                $user->password          = Hash::make($request->password);
                $user->profile_image_url = $request->input('profile_image_url');

                if ($request->boolean('set_as_verify_email')) {
                    $user->email_verified_at = now();
                }

                $user->is_administrator = true;
                $user->is_default       = false;

                if ($isNew) {
                    $user->created_by_id = $user->created_by_id ?? Auth::id();
                }

                $user->save();

                LogBatch::endBatch();
            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.user.save.success'),
            ];
        } catch (Exception $exception) {

            Log::error('User save failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.user.save.failed'),
            ];
        }
    }

    public function activate(User $user): array
    {
        try {

            DB::transaction(function () use ($user) {
                LogBatch::startBatch();

                $user->restore();

                LogBatch::endBatch();

            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.user.active.success'),
            ];
        } catch (Exception $exception) {

            Log::error('User activate failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.user.active.failed'),
            ];
        }
    }

    public function deactivate(User $user): array
    {

        try {
            DB::transaction(function () use ($user) {
                LogBatch::startBatch();

                $user->delete();

                LogBatch::endBatch();

            });

            return [
                'status'  => 'success',
                'message' => __('status-messages.user.inactive.success'),
            ];
        } catch (Exception $exception) {

            Log::error('User deactivate failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.user.inactive.failed'),
            ];
        }
    }

    public function delete(User $user): array
    {

        try {

            DB::transaction(function () use ($user) {
                LogBatch::startBatch();

                $user->forceDelete();

                LogBatch::endBatch();

            });
            return [
                'status'  => 'success',
                'message' => __('status-messages.user.delete.success'),
            ];
        } catch (Exception $exception) {
            Log::error('User delete failed.', [
                'exception' => $exception,
            ]);

            return [
                'status'  => 'error',
                'message' => __('status-messages.user.delete.failed'),
            ];
        }
    }
}
