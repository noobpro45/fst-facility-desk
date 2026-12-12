<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\LocationSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminMasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_and_location_seeders_populate_expected_fst_master_data(): void
    {
        $this->seed([CategorySeeder::class, LocationSeeder::class]);

        $this->assertSame(8, Category::count());
        $expectedCategories = [
            'Ruang Kelas',
            'Laboratorium',
            'Komputer',
            'Jaringan Internet',
            'AC',
            'Proyektor',
            'Lift',
            'Fasilitas Lainnya',
        ];

        foreach ($expectedCategories as $name) {
            $this->assertDatabaseHas('categories', ['name_id' => $name]);
        }

        $this->assertGreaterThanOrEqual(12, Location::count());
        $sampleLocation = Location::where('code', 'FST-C-201')->firstOrFail();
        $this->assertNotNull($sampleLocation->latitude);
        $this->assertNotNull($sampleLocation->longitude);
        $this->assertTrue($sampleLocation->hasCoordinates());
    }

    public function test_non_admin_users_are_forbidden_from_master_crud_routes_and_policies(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();
        $category = Category::factory()->create();
        $location = Location::factory()->create();
        $targetUser = User::factory()->pelapor()->create();

        foreach ([$petugas, $pelapor] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('admin.categories.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.categories.store'), [])->assertForbidden();
            $this->actingAs($nonAdmin)->delete(route('admin.categories.destroy', $category))->assertForbidden();

            $this->actingAs($nonAdmin)->get(route('admin.locations.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.locations.store'), [])->assertForbidden();
            $this->actingAs($nonAdmin)->delete(route('admin.locations.destroy', $location))->assertForbidden();

            $this->actingAs($nonAdmin)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.users.store'), [])->assertForbidden();
            $this->actingAs($nonAdmin)->patch(route('admin.users.toggle-active', $targetUser))->assertForbidden();
            $this->actingAs($nonAdmin)->delete(route('admin.users.destroy', $targetUser))->assertForbidden();

            // Policy-level verification
            $this->assertTrue($nonAdmin->can('viewAny', Category::class));
            $this->assertFalse($nonAdmin->can('create', Category::class));
            $this->assertTrue($nonAdmin->can('viewAny', Location::class));
            $this->assertFalse($nonAdmin->can('create', Location::class));
            $this->assertFalse($nonAdmin->can('viewAny', User::class));
        }
    }

    public function test_admin_can_crud_categories_and_cannot_delete_category_referenced_by_reports(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name_id' => 'Sanitasi Kampus',
                'name_en' => 'Campus Sanitation',
                'slug' => '',
                'icon' => 'wrench',
                'description' => 'Toilet dan keran air gedung FST.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'campus-sanitation')->firstOrFail();
        $this->assertSame('Sanitasi Kampus', $category->localizedName('id'));
        $this->assertSame('Campus Sanitation', $category->localizedName('en'));

        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['search' => 'Sanitasi']))
            ->assertOk()
            ->assertSee('Sanitasi Kampus');

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name_id' => 'Sanitasi & Air',
                'name_en' => 'Sanitation & Water',
                'slug' => 'sanitation-water',
                'icon' => 'wrench',
                'description' => 'Diperbarui.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name_id' => 'Sanitasi & Air',
            'slug' => 'sanitation-water',
        ]);

        // Simulate an existing report referencing this category
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
        });
        DB::table('reports')->insert(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Once unreferenced, deletion succeeds
        DB::table('reports')->delete();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_crud_locations_and_cannot_delete_location_referenced_by_reports(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.locations.store'), [
                'code' => 'fst-e-101',
                'building' => 'Gedung E Inovasi',
                'floor' => 'Lantai 1',
                'room' => 'Studio Desain FST',
                'latitude' => '-7.0521000',
                'longitude' => '110.4421000',
                'description' => 'Dekat pintu selatan.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.locations.index'));

        $location = Location::where('code', 'FST-E-101')->firstOrFail();
        $this->assertSame(-7.0521, $location->latitude);

        $this->actingAs($admin)
            ->get(route('admin.locations.index', ['building' => 'Gedung E Inovasi']))
            ->assertOk()
            ->assertSee('Studio Desain FST');

        $this->actingAs($admin)
            ->put(route('admin.locations.update', $location), [
                'code' => 'FST-E-102',
                'building' => 'Gedung E Inovasi',
                'floor' => 'Lantai 1',
                'room' => 'Studio Desain & Riset',
                'latitude' => '-7.0522000',
                'longitude' => '110.4422000',
                'description' => 'Updated landmark.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.locations.index'));

        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'code' => 'FST-E-102',
            'room' => 'Studio Desain & Riset',
        ]);

        // Simulate an existing report referencing this location
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
        });
        DB::table('reports')->insert(['location_id' => $location->id]);

        $this->actingAs($admin)
            ->delete(route('admin.locations.destroy', $location))
            ->assertRedirect(route('admin.locations.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('locations', ['id' => $location->id]);

        DB::table('reports')->delete();

        $this->actingAs($admin)
            ->delete(route('admin.locations.destroy', $location))
            ->assertRedirect(route('admin.locations.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('locations', ['id' => $location->id]);
    }

    public function test_admin_can_manage_users_and_cannot_delete_or_deactivate_self(): void
    {
        $admin = User::factory()->admin()->create();

        // Create new Petugas account
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Teknisi Baru FST',
                'email' => 'teknisi.baru@fst.ac.id',
                'role' => UserRole::Petugas->value,
                'identity_number' => '199105052020011002',
                'phone' => '081299988877',
                'unit_or_department' => 'Unit Sarpras',
                'preferred_locale' => 'id',
                'is_active' => '1',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $managed = User::where('email', 'teknisi.baru@fst.ac.id')->firstOrFail();
        $this->assertSame(UserRole::Petugas, $managed->role);

        // Toggle active status of another user
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $managed))
            ->assertRedirect(route('admin.users.index'));
        $this->assertFalse($managed->fresh()->is_active);

        // Update user role without changing password
        $this->actingAs($admin)
            ->put(route('admin.users.update', $managed), [
                'name' => 'Teknisi Senior FST',
                'email' => 'teknisi.baru@fst.ac.id',
                'role' => UserRole::Admin->value,
                'identity_number' => '199105052020011002',
                'phone' => '081299988877',
                'unit_or_department' => 'Unit Sarpras',
                'preferred_locale' => 'en',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame(UserRole::Admin, $managed->fresh()->role);
        $this->assertTrue($managed->fresh()->is_active);

        // Self-protection: Admin cannot delete or deactivate self
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $admin))
            ->assertForbidden();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => UserRole::Admin->value,
                'preferred_locale' => $admin->preferred_locale,
                'is_active' => '0',
            ])
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);

        // Deleting another user works
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $managed))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $managed->id]);
    }
}
