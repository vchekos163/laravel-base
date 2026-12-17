<?php

namespace Tests\Feature;

use App\Livewire\Users\Table;
use App\Livewire\Users\UserForm;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ModuleRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }

    private function admin(): User
    {
        return User::factory()->create()->assignRole('admin');
    }

    public function test_guests_cannot_reach_modules(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_admin_module_requires_the_admin_role(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/users')->assertForbidden();
    }

    public function test_url_is_mapped_to_controller_action_and_parameters(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/users/create')->assertOk();
        $this->actingAs($admin)->get("/admin/users/edit/user_id/{$admin->id}")->assertOk()->assertSee($admin->email);
    }

    public function test_unknown_or_malformed_urls_are_not_found(): void
    {
        $this->actingAs($this->admin());

        foreach ([
            '/nope',
            '/admin/nope',
            '/admin/users/nope',
            '/admin/users/middleware',
            '/admin/users/edit',
            '/admin/users/edit/user_id/abc',
            '/admin/users/edit/user_id/999',
        ] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_admin_can_create_a_user_from_the_form(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(UserForm::class)
            ->set('data.name', 'New Person')
            ->set('data.email', 'new@example.com')
            ->set('data.password', 'secret-password')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue(auth()->validate(['email' => 'new@example.com', 'password' => 'secret-password']));
    }

    public function test_form_rejects_a_duplicate_email(): void
    {
        $admin = $this->admin();
        $other = User::factory()->create();

        $this->actingAs($admin);

        Livewire::test(UserForm::class, ['userId' => $other->id])
            ->set('data.email', $admin->email)
            ->call('save')
            ->assertHasErrors('data.email');
    }

    public function test_admin_cannot_delete_themselves_from_the_grid(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin);

        Livewire::test(Table::class)->call('delete', $admin->id);

        $this->assertNotNull($admin->fresh());
    }
}
