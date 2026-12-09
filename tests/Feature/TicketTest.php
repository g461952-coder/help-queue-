<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_waiting_tickets_in_order(): void
    {
        $topic = Topic::create(['name' => 'Git']);
        Ticket::create(['name' => 'First', 'topic_id' => $topic->id]);
        Ticket::create(['name' => 'Second', 'topic_id' => $topic->id]);

        $response = $this->get(route('tickets.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['First', 'Second']);
    }

    public function test_create_form_saves_a_ticket(): void
    {
        $topic = Topic::create(['name' => 'Laravel']);

        $response = $this->post(route('tickets.store'), [
            'name' => 'Amine',
            'topic_id' => $topic->id,
            'description' => 'Route not found',
        ]);

        $response->assertRedirect(route('tickets.index'));
        $this->assertDatabaseHas('tickets', [
            'name' => 'Amine',
            'topic_id' => $topic->id,
            'status' => 'waiting',
        ]);
    }

    public function test_create_form_rejects_empty_fields(): void
    {
        $response = $this->post(route('tickets.store'), []);

        $response->assertSessionHasErrors(['name', 'topic_id']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_status_can_advance_from_waiting_to_helping(): void
    {
        $topic = Topic::create(['name' => 'Blade']);
        $ticket = Ticket::create(['name' => 'Nadia', 'topic_id' => $topic->id]);

        $this->patch(route('tickets.update', $ticket), ['status' => 'helping'])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'helping',
        ]);
    }

    public function test_ticket_can_be_deleted(): void
    {
        $topic = Topic::create(['name' => 'Setup']);
        $ticket = Ticket::create(['name' => 'Karim', 'topic_id' => $topic->id]);

        $this->delete(route('tickets.destroy', $ticket))
            ->assertRedirect(route('tickets.index'));

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }
}