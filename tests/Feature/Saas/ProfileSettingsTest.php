<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\Hash;
use Modules\Management\UserManagement\User\Database\Models\Model as User;
use Tests\TenancyTestCase;

/** My profile page: details save without the old required "state", password rules are real. */
class ProfileSettingsTest extends TenancyTestCase
{
    private function owner(string $slug): array
    {
        $shop = $this->makeTenant($slug, 'active', 'basic');
        $owner = $this->makeOwner($shop);

        return [$shop, $owner, $this->loginToken($shop)];
    }

    public function test_profile_saves_with_only_the_required_fields(): void
    {
        [$shop, $owner, $token] = $this->owner('prof-a');

        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/user-profile-update'), [
            'name' => 'Rahim Uddin', 'email' => 'owner@shop.test',
            'city' => 'Dhaka', 'country' => 'Bangladesh',
            'phone_numbers' => json_encode(['01700000000']),
            'social_media' => json_encode([['media_name' => 'facebook', 'media_link' => 'https://facebook.com/rahim']]),
        ])->assertStatus(201)->assertJsonPath('status', 'success');

        tenancy()->runAs($shop, function () use ($owner) {
            $user = User::with('address')->find($owner->id);
            $this->assertSame('Rahim Uddin', $user->name);
            $this->assertSame('Dhaka, Bangladesh', $user->address->address, 'empty parts are left out');
        });
    }

    public function test_password_change_rules(): void
    {
        [$shop, $owner, $token] = $this->owner('prof-b');
        $url = $this->shopUrl($shop, 'api/v1/user-change-password');
        $call = fn (array $data) => $this->freshAuth()->withToken($token)->postJson($url, $data);

        $call(['current_password' => 'wrong-pass', 'new_password' => 'new-secret-1', 'confirm_new_password' => 'new-secret-1'])
            ->assertStatus(422)->assertJsonPath('errors.current_password.0', 'Current password is not correct');
        $call(['current_password' => 'secret-123', 'new_password' => 'short', 'confirm_new_password' => 'short'])
            ->assertStatus(422)->assertJsonStructure(['errors' => ['new_password']]);
        $call(['current_password' => 'secret-123', 'new_password' => 'new-secret-1', 'confirm_new_password' => 'other-one'])
            ->assertStatus(422)->assertJsonStructure(['errors' => ['confirm_new_password']]);
        $call(['current_password' => 'secret-123', 'new_password' => 'secret-123', 'confirm_new_password' => 'secret-123'])
            ->assertStatus(422)->assertJsonStructure(['errors' => ['new_password']]);

        $call(['current_password' => 'secret-123', 'new_password' => 'new-secret-1', 'confirm_new_password' => 'new-secret-1'])->assertStatus(201);
        tenancy()->runAs($shop, fn () => $this->assertTrue(Hash::check('new-secret-1', User::find($owner->id)->password)));
    }
}
