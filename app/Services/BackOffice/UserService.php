<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\UserServiceContract;
use App\Helpers\MediaHelper;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class UserService implements UserServiceContract
{
    public function new (): User
    {
        return new User();
    }

    public function record($slug): User
    {
        return User::where("slug", $slug)->firstOrFail();
    }

    public function recordOnlyTrash($slug): User
    {
        return User::onlyTrashed()->where("slug", $slug)->firstOrFail();
    }

    public function recordWithTrash($slug): User
    {
        return User::withTrashed()->where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, User $record): User
    {
        $record->load([
            'createdBy',
            'activities' => fn($query) => $query->latest(),
            'activities.causer',
        ]);
        $record->updatedBy     = $record->updatedBy() ?? null;
        $record->profile_image = $record->profileImage();
        return $record;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $records = User::withTrashed();
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active") && ($request->input('is_active') == true)) {
            $records = $records->whereNot("deleted_at");
        }

        if ($request->filled("is_inactive") && ($request->input('is_inactive') == true)) {
            $records = $records->whereNotNull("deleted_at");
        }

        if ($request->filled("created_by_id")) {
            $records = $records->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $records = $records->whereDate("created_at", '<=', $date);
        }

        if ($request->filled("search")) {
            $records = $records->where('name', 'like', '%' . $request->input('search') . '%')
                ->orWhere('email', 'like', '%' . $request->input('search') . '%')
                ->orWhere('mobile', 'like', '%' . $request->input('search') . '%');
        }
        $records = $records->whereNot("id", Auth::user()->id)->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(UserRequest $request, User $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->name              = $request->input('name');
            $record->email             = $request->input('email');
            $record->birth_date        = $request->input('birth_date');
            $record->gender            = $request->input('gender');
            $record->religion          = $request->input('religion');
            $record->marital_status    = $request->input('marital_status');
            $record->mobile            = $request->input('mobile');
            $record->email_verified_at = null;
            $record->profession        = $request->input('profession');
            $record->password          = Hash::make($request->password);

            if ($request->filled('set_as_verify_email') && ($request->input('set_as_verify_email') == true)) {
                $record->email_verified_at = now();
            }

            $record->is_administrator = true;
            $record->is_default       = false;

            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            self::saveImage($request, $record);

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.user.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Product category save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.user.save.failed"),
            ];
        }
    }

    public function active(User $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->restory();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.user.active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste active failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.user.active.failed"),
            ];
        }
    }

    public function inactive(User $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.user.inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste inactive failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.user.inactive.failed"),
            ];
        }
    }

    public function delete(User $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->forcedelete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.user.delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste delete failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.user.delete.failed"),
            ];
        }
    }

    private static function saveImage(UserRequest $request, User $record)
    {
        if ($request->hasFile('upload_thumbnail_image')) {
            self::deleteExtingprofileImage($record);

            $profileImage = $request->file('upload_thumbnail_image');

            if ($profileImage) {
                $extension = $profileImage->getUserOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($record->name, $extension, 200);

                $record->addMedia($profileImage)
                    ->usingFileName($fileName)
                    ->usingName($record->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $record->name,
                            "caption" => $record->name,
                            "role"    => MediaHelper::MEDIA_ROLE_PROFILE_IMAGE,
                        ]
                    )
                    ->toMediaCollection($record->media_collection_name);
            }
        }

        if ($request->input('media_selected_thumbnail_image_url')) {
            self::deleteExtingprofileImage($record);
            $mediaprofileImageUrl       = $request->input('media_selected_thumbnail_image_url');
            $mediaprofileImageExtension = pathinfo($mediaprofileImageUrl, PATHINFO_EXTENSION);
            $mediaprofileImageFileName  = MediaHelper::generateMediaName($record->name, $mediaprofileImageExtension, 200);

            $record->addMediaFromUrl($mediaprofileImageUrl)
                ->usingName($record->name)
                ->usingFileName($mediaprofileImageFileName)
                ->withCustomProperties(
                    [
                        "caption" => $record->name,
                        "alt"     => $record->name,
                        "role"    => MediaHelper::MEDIA_ROLE_PROFILE_IMAGE,
                    ]
                )
                ->toMediaCollection($record->media_collection_name);
        }
    }

    private static function deleteExtingprofileImage(User $record)
    {
        $extingprofileImage = $record->profileImage();
        if ($extingprofileImage) {
            $extingprofileImage->delete();
        }
    }

}
