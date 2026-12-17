<?php

namespace Tests\Feature;

use App\Http\Controllers\ContactController;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'phone' => '0300 1234567',
            'subject' => ContactController::SUBJECTS[0],
            'message' => 'Hello, I have a question about my order.',
            'website' => '',
        ], $override);
    }

    public function test_the_page_shows_the_store_address(): void
    {
        $this->get(route('contact'))->assertOk()->assertSee('Sector 6, Musharaf Colony, Hawksbay Road, Karachi');
    }

    public function test_a_message_is_saved_in_the_database(): void
    {
        $this->post(route('contact.store'), $this->payload())->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contacts', ['email' => 'sara@example.com', 'is_read' => false]);
    }

    public function test_bots_that_fill_the_hidden_field_are_ignored(): void
    {
        $this->post(route('contact.store'), $this->payload(['website' => 'http://spam.example']))
            ->assertRedirect(route('contact'));

        $this->assertSame(0, Contact::count());
    }

    public function test_bad_messages_are_rejected(): void
    {
        $this->post(route('contact.store'), $this->payload(['message' => 'short', 'email' => 'nope']))
            ->assertSessionHasErrors(['message', 'email']);

        $this->assertSame(0, Contact::count());
    }

    public function test_an_admin_can_read_and_manage_messages(): void
    {
        $contact = Contact::create(['name' => 'Sara', 'email' => 'sara@example.com', 'subject' => 'Delivery', 'message' => 'When will it come?', 'is_read' => false]);
        $this->actingAs($this->makeAdmin());

        $this->get(route('admin.contacts.show', $contact->id))->assertOk()->assertSee('When will it come?');
                $this->assertTrue((bool) $contact->fresh()->is_read, 'Opening a message marks it as read');

        $this->patch(route('admin.contacts.toggle', $contact->id), ['value' => 0]);
              $this->assertFalse((bool) $contact->fresh()->is_read);

        $this->delete(route('admin.contacts.destroy', $contact->id))->assertRedirect(route('admin.contacts.index'));
        $this->assertSame(0, Contact::count());
    }

    public function test_customers_cannot_open_the_messages(): void
    {
        $this->actingAs($this->makeCustomer());

        $this->get(route('admin.contacts.index'))->assertForbidden();
    }
}