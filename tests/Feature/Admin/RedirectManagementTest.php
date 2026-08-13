<?php

namespace Tests\Feature\Admin;

use App\Models\Redirect;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RedirectManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_guest_cannot_manage_redirects(): void
    {
        $this->get(route('admin.redirects.index'))->assertRedirect('/root');
    }

    public function test_admin_can_create_a_redirect_and_paths_are_normalized(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.redirects.store'), [
            'from_path' => 'product/old-slug/',
            'to_path' => '/product/new-slug',
            'status_code' => 301,
        ]);

        $response->assertRedirect(route('admin.redirects.index'));
        $this->assertDatabaseHas('redirects', [
            'from_path' => '/product/old-slug',
            'to_path' => '/product/new-slug',
            'status_code' => 301,
        ]);
    }

    public function test_duplicate_from_path_is_rejected(): void
    {
        $admin = $this->admin();
        Redirect::create(['from_path' => '/old', 'to_path' => '/new', 'status_code' => 301]);

        $response = $this->actingAs($admin)->post(route('admin.redirects.store'), [
            'from_path' => '/old',
            'to_path' => '/somewhere-else',
            'status_code' => 301,
        ]);

        $response->assertSessionHasErrors('from_path');
    }

    public function test_admin_can_delete_a_redirect(): void
    {
        $admin = $this->admin();
        $redirect = Redirect::create(['from_path' => '/old', 'to_path' => '/new', 'status_code' => 301]);

        $response = $this->actingAs($admin)->delete(route('admin.redirects.destroy', $redirect));

        $response->assertRedirect(route('admin.redirects.index'));
        $this->assertDatabaseMissing('redirects', ['id' => $redirect->id]);
    }

    public function test_visiting_a_redirected_path_issues_the_configured_redirect(): void
    {
        Redirect::create(['from_path' => '/product/discontinued-item', 'to_path' => '/shop', 'status_code' => 301]);

        $response = $this->get('/product/discontinued-item');

        $response->assertRedirect('/shop');
        $response->assertStatus(301);
    }

    public function test_visiting_an_unmapped_unknown_path_still_404s(): void
    {
        $response = $this->get('/no-such-page-and-no-redirect');

        $response->assertStatus(404);
    }
}
