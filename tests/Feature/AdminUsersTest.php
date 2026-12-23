<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Policies\UserPolicy;
use Database\Seeders\AdminUserSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(array $attributes = []): User
    {
        return User::factory()->create($attributes);
    }

    public function test_ghost_is_hidden_from_non_ghost_admins_in_resource_query(): void
    {
        $super = $this->makeUser(['email' => 'superadmin@tfhsin.org', 'is_super_admin' => true]);
        $ghost = $this->makeUser(['email' => 'devadmin@tfhsin.org', 'is_super_admin' => true, 'is_ghost' => true]);

        $this->actingAs($super);
        $visible = UserResource::getEloquentQuery()->pluck('email')->all();
        $this->assertContains('superadmin@tfhsin.org', $visible);
        $this->assertNotContains('devadmin@tfhsin.org', $visible);

        $this->actingAs($ghost);
        $visible = UserResource::getEloquentQuery()->pluck('email')->all();
        $this->assertContains('superadmin@tfhsin.org', $visible);
        $this->assertContains('devadmin@tfhsin.org', $visible);
    }

    public function test_policy_blocks_non_ghost_from_ghost_record_and_non_super_from_resource(): void
    {
        $super = $this->makeUser(['is_super_admin' => true]);
        $ghost = $this->makeUser(['is_super_admin' => true, 'is_ghost' => true]);
        $staff = $this->makeUser(['email' => 'staff@tfhsin.org']);
        $policy = new UserPolicy;

        $this->assertTrue($policy->viewAny($super));
        $this->assertTrue($policy->viewAny($ghost));
        $this->assertFalse($policy->viewAny($staff));

        $this->assertFalse($policy->view($super, $ghost));
        $this->assertFalse($policy->update($super, $ghost));
        $this->assertFalse($policy->delete($super, $ghost));
        $this->assertTrue($policy->view($ghost, $super));
        $this->assertTrue($policy->update($ghost, $ghost));

        // Cannot delete self.
        $this->assertFalse($policy->delete($super, $super));
    }

    public function test_can_access_panel_rules(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertTrue($this->makeUser(['is_super_admin' => true])->canAccessPanel($panel));
        $this->assertTrue($this->makeUser(['is_ghost' => true])->canAccessPanel($panel));
        $this->assertTrue($this->makeUser(['email' => 'staff@tfhsin.org'])->canAccessPanel($panel));
        $this->assertFalse($this->makeUser(['email' => 'outsider@example.com'])->canAccessPanel($panel));
    }

    public function test_admin_seeder_skips_without_env_and_creates_with_env(): void
    {
        putenv('THSIN_SUPERADMIN_PASSWORD');
        putenv('THSIN_DEVADMIN_PASSWORD');
        unset($_ENV['THSIN_SUPERADMIN_PASSWORD'], $_ENV['THSIN_DEVADMIN_PASSWORD']);
        unset($_SERVER['THSIN_SUPERADMIN_PASSWORD'], $_SERVER['THSIN_DEVADMIN_PASSWORD']);

        (new AdminUserSeeder)->run();
        $this->assertDatabaseMissing('users', ['email' => 'superadmin@tfhsin.org']);
        $this->assertDatabaseMissing('users', ['email' => 'devadmin@tfhsin.org']);

        $superPassword = Str::random(24);
        $devPassword = Str::random(24);
        putenv('THSIN_SUPERADMIN_PASSWORD='.$superPassword);
        putenv('THSIN_DEVADMIN_PASSWORD='.$devPassword);
        $_ENV['THSIN_SUPERADMIN_PASSWORD'] = $superPassword;
        $_ENV['THSIN_DEVADMIN_PASSWORD'] = $devPassword;
        $_SERVER['THSIN_SUPERADMIN_PASSWORD'] = $superPassword;
        $_SERVER['THSIN_DEVADMIN_PASSWORD'] = $devPassword;

        try {
            (new AdminUserSeeder)->run();

            $super = User::query()->where('email', 'superadmin@tfhsin.org')->firstOrFail();
            $ghost = User::query()->where('email', 'devadmin@tfhsin.org')->firstOrFail();

            $this->assertTrue($super->isSuperAdmin());
            $this->assertFalse($super->isGhost());
            $this->assertTrue(Hash::check($superPassword, $super->password));

            $this->assertTrue($ghost->isSuperAdmin());
            $this->assertTrue($ghost->isGhost());
            $this->assertTrue(Hash::check($devPassword, $ghost->password));
        } finally {
            putenv('THSIN_SUPERADMIN_PASSWORD');
            putenv('THSIN_DEVADMIN_PASSWORD');
            unset($_ENV['THSIN_SUPERADMIN_PASSWORD'], $_ENV['THSIN_DEVADMIN_PASSWORD']);
            unset($_SERVER['THSIN_SUPERADMIN_PASSWORD'], $_SERVER['THSIN_DEVADMIN_PASSWORD']);
        }
    }
}
