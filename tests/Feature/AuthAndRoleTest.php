<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_seeder_creates_demo_accounts_for_all_three_roles(): void
    {
        $this->seed(UserSeeder::class);

        $this->assertSame(5, User::count());
        $this->assertSame(1, User::where('role', UserRole::Admin->value)->count());
        $this->assertSame(2, User::where('role', UserRole::Petugas->value)->count());
        $this->assertSame(2, User::where('role', UserRole::Pelapor->value)->count());
    }

    public function test_public_registration_always_assigns_pelapor_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Mahasiswa Baru FST',
            'email' => 'maba@mhs.uinjkt.ac.id',
            'identity_number' => '11220910000099',
            'phone' => '081234567890',
            'unit_or_department' => 'Teknik Informatika',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'maba@mhs.uinjkt.ac.id')->firstOrFail();
        $this->assertSame(UserRole::Pelapor, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_active_user_can_login_and_logout(): void
    {
        $user = User::factory()->pelapor()->create([
            'email' => 'pelapor@uinjkt.ac.id',
            'password' => 'secret1234',
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'pelapor@uinjkt.ac.id',
            'password' => 'secret1234',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login_and_is_logged_out_if_deactivated(): void
    {
        $inactiveUser = User::factory()->inactive()->create([
            'email' => 'nonaktif@uinjkt.ac.id',
            'password' => 'password123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'nonaktif@uinjkt.ac.id',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $activeUser = User::factory()->create();
        $this->actingAs($activeUser)->get(route('dashboard'))->assertOk();

        $activeUser->update(['is_active' => false]);

        $this->actingAs($activeUser->fresh())
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_role_middleware_enforces_strict_access_boundaries(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();

        // Admin accesses all workspaces
        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('operations.desk'))->assertOk();
        $this->actingAs($admin)->get(route('admin.overview'))->assertOk();

        // Petugas accesses dashboard and operations desk, but not admin overview
        $this->actingAs($petugas)->get(route('dashboard'))->assertOk();
        $this->actingAs($petugas)->get(route('operations.desk'))->assertOk();
        $this->actingAs($petugas)->get(route('admin.overview'))->assertForbidden();

        // Pelapor accesses dashboard, but not operations desk or admin overview
        $this->actingAs($pelapor)->get(route('dashboard'))->assertOk();
        $this->actingAs($pelapor)->get(route('operations.desk'))->assertForbidden();
        $this->actingAs($pelapor)->get(route('admin.overview'))->assertForbidden();
    }
}
