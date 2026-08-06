<?php

namespace Tests\Feature\Demographics;

use App\Http\Requests\Demographics\StoreDemographicsRequest;
use App\Http\Requests\Demographics\UpdateDemographicsRequest;
use App\Models\Demographics\Demographics;
use App\Models\Users\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class DemographicsTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_request_requires_core_fields(): void
    {
        $rules = (new StoreDemographicsRequest)->rules();
        $validator = Validator::make([], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('first_name', $validator->errors()->messages());
        $this->assertArrayHasKey('last_name', $validator->errors()->messages());
        $this->assertArrayHasKey('birthdate', $validator->errors()->messages());
    }

    public function test_update_request_requires_core_fields(): void
    {
        $rules = (new UpdateDemographicsRequest)->rules();
        $validator = Validator::make([], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('first_name', $validator->errors()->messages());
        $this->assertArrayHasKey('last_name', $validator->errors()->messages());
        $this->assertArrayHasKey('birthdate', $validator->errors()->messages());
    }

    public function test_valid_demographics_data_passes_validation(): void
    {
        $validator = Validator::make([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'birthdate' => '1990-01-15',
        ], (new UpdateDemographicsRequest)->rules());

        $this->assertFalse($validator->fails());
    }

    public function test_demographics_enforces_one_to_one_morph_relation(): void
    {
        $user = User::factory()->create();

        Demographics::factory()->forUser($user)->create();

        $this->expectException(QueryException::class);

        Demographics::factory()->forUser($user)->create();
    }

    public function test_user_can_have_only_one_demographics_record(): void
    {
        $user = User::factory()->create();

        $user->demographics()->create();
        $user->load('demographics');

        $this->assertNotNull($user->demographics);
        $this->assertDatabaseCount('demographics', 1);
    }
}
