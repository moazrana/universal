<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Models\User;
use App\Services\Payments\PaymentSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaymentSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_guest_cannot_access_payment_settings(): void
    {
        $this->get(route('admin.settings.payments.edit'))->assertRedirect('/login');
    }

    public function test_manager_is_forbidden_from_payment_settings(): void
    {
        Role::findOrCreate('manager');
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $this->actingAs($manager)->get(route('admin.settings.payments.edit'))->assertForbidden();
    }

    public function test_admin_can_view_payment_settings(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.settings.payments.edit'));

        $response->assertOk();
        $response->assertSee('Enable Safepay at checkout');
    }

    public function test_admin_can_enable_safepay_and_set_keys(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->patch(route('admin.settings.payments.update'), [
            'safepay_enabled' => '1',
            'safepay_environment' => 'sandbox',
            'safepay_api_key' => 'key_123',
            'safepay_v1_secret' => 'v1_secret_123',
            'safepay_webhook_secret' => 'webhook_secret_123',
        ]);

        $response->assertRedirect(route('admin.settings.payments.edit'));

        $this->assertTrue(PaymentSettings::safepayEnabled());
        $this->assertSame([
            'environment' => 'sandbox',
            'apiKey' => 'key_123',
            'v1Secret' => 'v1_secret_123',
            'webhookSecret' => 'webhook_secret_123',
        ], PaymentSettings::safepayConfig());
    }

    public function test_secret_values_are_encrypted_at_rest(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.settings.payments.update'), [
            'safepay_enabled' => '1',
            'safepay_environment' => 'sandbox',
            'safepay_api_key' => 'super-secret-key',
            'safepay_v1_secret' => 'super-secret-v1',
            'safepay_webhook_secret' => 'super-secret-webhook',
        ]);

        $rawValue = DB::table('settings')->where('key', 'safepay_api_key')->value('value');

        $this->assertStringNotContainsString('super-secret-key', $rawValue);
        $this->assertSame('super-secret-key', Setting::get('safepay_api_key'));
    }

    public function test_leaving_secret_fields_blank_keeps_existing_values(): void
    {
        $admin = $this->admin();
        Setting::put('safepay_api_key', 'existing-key');

        $this->actingAs($admin)->patch(route('admin.settings.payments.update'), [
            'safepay_enabled' => '1',
            'safepay_environment' => 'production',
            'safepay_api_key' => '',
            'safepay_v1_secret' => '',
            'safepay_webhook_secret' => '',
        ]);

        $this->assertSame('existing-key', Setting::get('safepay_api_key'));
        $this->assertSame('production', Setting::get('safepay_environment'));
    }

    public function test_disabling_safepay_removes_it_from_checkout(): void
    {
        $admin = $this->admin();
        Setting::put('safepay_enabled', true);
        Setting::put('safepay_environment', 'sandbox');

        $this->assertTrue(PaymentSettings::safepayEnabled());

        $this->actingAs($admin)->patch(route('admin.settings.payments.update'), [
            'safepay_environment' => 'sandbox',
        ]);

        $this->assertFalse(PaymentSettings::safepayEnabled());
    }
}
