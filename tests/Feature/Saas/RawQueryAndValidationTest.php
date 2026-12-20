<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Management\Auth\Validations\RegisterValidation;
use Modules\Management\UserManagement\User\Database\Models\Model as User;
use Modules\Management\UserManagement\User\Validations\DataStoreValidation;
use Modules\Management\ProductManagement\Product\Validations\DataStoreValidation as ProductValidation;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Tests\TenancyTestCase;

/** F2.3 — raw queries and unique: rules respect the shop. */
class RawQueryAndValidationTest extends TenancyTestCase
{
    public function test_an_otp_only_works_in_its_own_shop(): void
    {
        $a = $this->makeTenant('otp-a');
        $b = $this->makeTenant('otp-b');
        DB::table('otp_codes')->insert(['tenant_id' => $a->id, 'email' => 'x@test.com', 'otp' => '123456', 'created_at' => now(), 'updated_at' => now()]);

        $body = ['email' => 'x@test.com', 'code' => ['1', '2', '3', '4', '5', '6']];

        $this->postJson($this->shopUrl($b, 'api/v1/verify-otp'), $body)->assertStatus(400);
        $this->postJson($this->shopUrl($a, 'api/v1/verify-otp'), $body)->assertOk();
    }

    public function test_email_uniqueness_is_per_shop(): void
    {
        $a = $this->makeTenant('val-a');
        $b = $this->makeTenant('val-b');
        tenancy()->runAs($a, fn () => User::create(['name' => 'Taken', 'email' => 'taken@test.com', 'password' => 'x']));

        foreach ([DataStoreValidation::class, RegisterValidation::class] as $request) {
            // rules() reads tenancy()->id(), so build them inside the shop context (as a request would)
            $fails = fn () => Validator::make(['email' => 'taken@test.com'], ['email' => (new $request())->rules()['email']])->fails();

            $failsInA = tenancy()->runAs($a, $fails);
            $failsInB = tenancy()->runAs($b, $fails);

            $this->assertTrue($failsInA, "$request: duplicate in the same shop must fail");
            $this->assertFalse($failsInB, "$request: same e-mail in another shop must pass");
        }
    }

    public function test_a_product_cannot_use_another_shops_category(): void
    {
        $a = $this->makeTenant('cat-a');
        $b = $this->makeTenant('cat-b');
        $catA = tenancy()->runAs($a, fn () => Category::create(['category_name' => 'A', 'status' => 'active']));
        $catB = tenancy()->runAs($b, fn () => Category::create(['category_name' => 'B', 'status' => 'active']));

        $check = fn ($id) => Validator::make(['category_id' => $id], ['category_id' => (new ProductValidation())->rules()['category_id']])->fails();

        $this->assertFalse(tenancy()->runAs($a, fn () => $check($catA->id)), 'own category is accepted');
        $this->assertTrue(tenancy()->runAs($a, fn () => $check($catB->id)), "another shop's category is rejected");
        $this->assertFalse(tenancy()->runAs($a, fn () => $check(null)), 'no category is still allowed');
    }
}
