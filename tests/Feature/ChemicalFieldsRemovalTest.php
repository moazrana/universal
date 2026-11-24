<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ChemicalFieldsRemovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_page_and_shop_do_not_show_chemical_fields(): void
    {
        $product = Product::factory()->for(Category::factory())->create([
            'is_active' => true,
            'cas_number' => '67-56-1',
            'chemical_formula' => 'CH3OH',
            'purity_grade' => 'HPLC',
            'hazard_class' => 'Flammable',
        ]);

        $this->get('/product/'.$product->slug)
            ->assertOk()
            ->assertDontSee('67-56-1')
            ->assertDontSee('CH3OH')
            ->assertDontSee('CAS number')
            ->assertDontSee('Hazard class');

        $this->get(route('shop'))
            ->assertOk()
            ->assertDontSee('name="purity_grade"', false)
            ->assertDontSee('name="hazard_class"', false);
    }

    public function test_admin_product_form_has_no_chemical_fields(): void
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertDontSee('name="cas_number"', false)
            ->assertDontSee('name="chemical_formula"', false)
            ->assertDontSee('name="purity_grade"', false)
            ->assertDontSee('name="hazard_class"', false);
    }
}
