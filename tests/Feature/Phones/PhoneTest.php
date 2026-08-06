<?php

namespace Tests\Feature\Phones;

use App\Http\Requests\Phones\StorePhoneRequest;
use App\Http\Requests\Phones\UpdatePhoneRequest;
use App\Models\Demographics\Demographics;
use App\Models\Phones\Phone;
use App\Models\Users\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PhoneTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_request_requires_core_fields(): void
    {
        $rules = (new StorePhoneRequest)->rules();
        $validator = Validator::make([], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('country_code', $validator->errors()->messages());
        $this->assertArrayHasKey('number', $validator->errors()->messages());
    }

    public function test_update_request_requires_core_fields(): void
    {
        $rules = (new UpdatePhoneRequest)->rules();
        $validator = Validator::make([], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('country_code', $validator->errors()->messages());
        $this->assertArrayHasKey('number', $validator->errors()->messages());
    }

    public function test_valid_phone_data_passes_validation(): void
    {
        $validator = Validator::make([
            'country_code' => '+1',
            'number' => '5551234567',
            'type' => 'mobile',
        ], (new StorePhoneRequest)->rules());

        $this->assertFalse($validator->fails());
    }

    public function test_store_request_rejects_invalid_phone_type(): void
    {
        $validator = Validator::make([
            'country_code' => '+1',
            'number' => '5551234567',
            'type' => 'fax',
        ], (new StorePhoneRequest)->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('type', $validator->errors()->messages());
    }

    public function test_phone_enforces_one_to_one_demographics_relation(): void
    {
        $demographics = Demographics::factory()
            ->forUser(User::factory()->create())
            ->create();

        Phone::factory()->forDemographics($demographics)->create();

        $this->expectException(QueryException::class);

        Phone::factory()->forDemographics($demographics)->create();
    }

    public function test_demographics_can_have_only_one_phone(): void
    {
        $demographics = Demographics::factory()
            ->forUser(User::factory()->create())
            ->create();

        $demographics->phone()->create([
            'country_code' => '+1',
            'number' => '5551234567',
            'type' => 'mobile',
        ]);

        $this->assertNotNull($demographics->fresh()->phone);
        $this->assertDatabaseCount('phones', 1);
    }
}
