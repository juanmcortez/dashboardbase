<?php

namespace Tests\Feature\Addresses;

use App\Http\Requests\Addresses\StoreAddressRequest;
use App\Http\Requests\Addresses\UpdateAddressRequest;
use App\Models\Addresses\Address;
use App\Models\Demographics\Demographics;
use App\Models\Users\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class AddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_request_requires_core_fields(): void
    {
        $rules = (new StoreAddressRequest)->rules();
        $validator = Validator::make([], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('line1', $validator->errors()->messages());
        $this->assertArrayHasKey('city', $validator->errors()->messages());
        $this->assertArrayHasKey('state', $validator->errors()->messages());
        $this->assertArrayHasKey('postal_code', $validator->errors()->messages());
        $this->assertArrayHasKey('country', $validator->errors()->messages());
    }

    public function test_update_request_requires_core_fields(): void
    {
        $rules = (new UpdateAddressRequest)->rules();
        $validator = Validator::make([], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('line1', $validator->errors()->messages());
        $this->assertArrayHasKey('city', $validator->errors()->messages());
        $this->assertArrayHasKey('state', $validator->errors()->messages());
        $this->assertArrayHasKey('postal_code', $validator->errors()->messages());
        $this->assertArrayHasKey('country', $validator->errors()->messages());
    }

    public function test_valid_address_data_passes_validation(): void
    {
        $validator = Validator::make([
            'line1' => '123 Main St',
            'line2' => 'Apt 4',
            'city' => 'Springfield',
            'state' => 'IL',
            'postal_code' => '62701',
            'country' => 'US',
        ], (new StoreAddressRequest)->rules());

        $this->assertFalse($validator->fails());
    }

    public function test_address_enforces_one_to_one_demographics_relation(): void
    {
        $demographics = Demographics::factory()
            ->forUser(User::factory()->create())
            ->create();

        Address::factory()->forDemographics($demographics)->create();

        $this->expectException(QueryException::class);

        Address::factory()->forDemographics($demographics)->create();
    }

    public function test_demographics_can_have_only_one_address(): void
    {
        $demographics = Demographics::factory()
            ->forUser(User::factory()->create())
            ->create();

        $demographics->address()->create([
            'line1' => '123 Main St',
            'city' => 'Springfield',
            'state' => 'IL',
            'postal_code' => '62701',
            'country' => 'US',
        ]);

        $this->assertNotNull($demographics->fresh()->address);
        $this->assertDatabaseCount('addresses', 1);
    }
}
