<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileAndLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_authenticated_user_can_switch_language_between_id_and_en(): void
    {
        $this->post(route('locale.switch', 'en'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in to Facility Service Desk');

        $this->post(route('locale.switch', 'id'))
            ->assertSessionHas('locale', 'id');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Meja Layanan Fasilitas');

        $user = User::factory()->create(['preferred_locale' => 'id']);

        $this->actingAs($user)
            ->post(route('locale.switch', 'en'))
            ->assertSessionHas('locale', 'en');

        $this->assertSame('en', $user->fresh()->preferred_locale);
    }

    public function test_invalid_locale_is_rejected(): void
    {
        $this->post(route('locale.switch', 'fr'))->assertStatus(400);
    }

    public function test_authenticated_user_can_update_profile_and_password(): void
    {
        $user = User::factory()->pelapor()->create([
            'password' => 'oldpassword123',
            'preferred_locale' => 'id',
        ]);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Nadia Putri, S.Kom.',
                'email' => $user->email,
                'identity_number' => '24060123139999',
                'phone' => '081299998888',
                'unit_or_department' => 'Lab Sistem Cerdas',
                'preferred_locale' => 'en',
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Nadia Putri, S.Kom.', $user->name);
        $this->assertSame('24060123139999', $user->identity_number);
        $this->assertSame('en', $user->preferred_locale);

        // Wrong current password fails
        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'wrongpassword',
                'password' => 'newpassword456',
                'password_confirmation' => 'newpassword456',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('current_password');

        // Correct current password succeeds
        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'oldpassword123',
                'password' => 'newpassword456',
                'password_confirmation' => 'newpassword456',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('newpassword456', $user->fresh()->password));
    }
}
