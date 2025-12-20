<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityLogFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;

        $logName       = $this->faker->name();
        $description   = $this->faker->sentence(100);
        $properties    = null;
        $subjectTypeId = null;
        $subjectType   = null;

        return [
            'log_name'     => $logName,
            'description'  => $description,
            'properties'   => $properties,
            'subject_id'   => $subjectTypeId,
            'subject_type' => $subjectType,

            'causer_id'    => $user?->id ?? null,
            'causer_type'  => $user?->getMorphClass()  ?? null,
        ];
    }
}
