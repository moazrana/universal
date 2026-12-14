<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ayesha Khan',
            'email' => 'ayesha@example.com',
            'phone' => '0300 1234567',
            'subject' => 'Bulk order quote',
            'message' => 'We need 50 beakers and 20 burettes for our university lab.',
            'website' => '',
            'form_token' => encrypt(now()->subMinute()->timestamp),
        ], $overrides);
    }

    public function test_homepage_has_shop_title_and_contact_form_instead_of_mailto(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<title>Lab &amp; Clinical Supplies, Lahore | Universal Scientific Supply Company</title>', false);
        $response->assertSee('id="contact"', false);
        $response->assertSee(route('contact.store'), false);
        $response->assertDontSee('Bulk%20order%20quote', false);
    }

    public function test_subject_query_param_prefills_the_form(): void
    {
        $this->get('/?subject='.urlencode('Quote request: Beaker 250ml'))
            ->assertSee('value="Quote request: Beaker 250ml"', false);
    }

    public function test_valid_message_is_stored_and_emailed_to_the_shop(): void
    {
        Mail::fake();
        config(['mail.contact_notification_address' => 'sales@example.com']);

        $response = $this->post(route('contact.store'), $this->validPayload());

        $response->assertRedirect(route('home').'#contact');
        $response->assertSessionHas('contact_status');

        $message = ContactMessage::sole();
        $this->assertSame('ayesha@example.com', $message->email);
        $this->assertSame('Bulk order quote', $message->subject);

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail) use ($message) {
            return $mail->hasTo('sales@example.com')
                && $mail->hasReplyTo('ayesha@example.com')
                && $mail->contactMessage->is($message);
        });
    }

    public function test_falls_back_to_order_notification_address(): void
    {
        Mail::fake();
        config([
            'mail.contact_notification_address' => null,
            'mail.order_notification_address' => 'orders@example.com',
        ]);

        $this->post(route('contact.store'), $this->validPayload());

        Mail::assertSent(ContactMessageMail::class, fn ($mail) => $mail->hasTo('orders@example.com'));
    }

    public function test_mail_failure_still_stores_message_and_shows_success(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->post(route('contact.store'), $this->validPayload())
            ->assertSessionHas('contact_status');

        $this->assertSame(1, ContactMessage::count());
    }

    public function test_invalid_input_is_rejected_with_errors(): void
    {
        Mail::fake();

        $this->from('/')
            ->post(route('contact.store'), $this->validPayload([
                'name' => '',
                'email' => 'not-an-email',
                'phone' => 'call me maybe',
                'message' => 'short',
            ]))
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors(['name', 'email', 'phone', 'message']);

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_honeypot_submission_is_silently_dropped(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->validPayload(['website' => 'http://spam.example']))
            ->assertSessionHas('contact_status');

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_too_fast_or_tampered_submission_is_silently_dropped(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->validPayload(['form_token' => encrypt(now()->timestamp)]));
        $this->post(route('contact.store'), $this->validPayload(['form_token' => 'garbage']));
        $this->post(route('contact.store'), $this->validPayload(['form_token' => null]));

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_submissions_are_rate_limited(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.store'), $this->validPayload())->assertRedirect();
        }

        $this->post(route('contact.store'), $this->validPayload())->assertStatus(429);
    }

    public function test_admin_can_list_view_and_delete_messages(): void
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $message = ContactMessage::create([
            'name' => 'Bilal',
            'email' => 'bilal@example.com',
            'message' => 'Do you stock pH meters?',
        ]);

        $this->actingAs($admin)->get(route('admin.contact-messages.index'))
            ->assertOk()->assertSee('Bilal');

        $this->actingAs($admin)->get(route('admin.contact-messages.show', $message))
            ->assertOk()->assertSee('Do you stock pH meters?');
        $this->assertNotNull($message->fresh()->read_at);

        $this->actingAs($admin)->delete(route('admin.contact-messages.destroy', $message))
            ->assertRedirect(route('admin.contact-messages.index'));
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_customers_cannot_see_messages(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.contact-messages.index'))->assertForbidden();
    }
}
