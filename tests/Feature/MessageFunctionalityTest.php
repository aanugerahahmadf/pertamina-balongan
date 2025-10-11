<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_view_messages()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $message = Message::factory()->create([
            'from_user_id' => $user->id,
            'to_user_id' => $otherUser->id,
            'body' => 'Test message'
        ]);

        $result = $this->actingAs($user)->get('/messages');

        $result->assertStatus(200);
        $result->assertSee('Test message');
    }

    /** @test */
    public function user_can_send_message()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $result = $this->actingAs($user)->post('/messages', [
            'to_user_id' => $otherUser->id,
            'body' => 'Hello, this is a test message!'
        ]);

        $result->assertStatus(302);
        $this->assertDatabaseHas('messages', [
            'from_user_id' => $user->id,
            'to_user_id' => $otherUser->id,
            'body' => 'Hello, this is a test message!'
        ]);
    }

    /** @test */
    public function user_can_delete_own_message()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $message = Message::factory()->create([
            'from_user_id' => $user->id,
            'to_user_id' => $otherUser->id,
            'body' => 'Test message to delete'
        ]);

        $result = $this->actingAs($user)->delete("/messages/{$message->id}");

        $result->assertStatus(302);
        $this->assertDatabaseMissing('messages', [
            'id' => $message->id
        ]);
    }

    /** @test */
    public function user_cannot_delete_others_messages()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $thirdUser = User::factory()->create();

        $message = Message::factory()->create([
            'from_user_id' => $otherUser->id,
            'to_user_id' => $thirdUser->id,
            'body' => 'Test message'
        ]);

        $result = $this->actingAs($user)->delete("/messages/{$message->id}");

        $result->assertStatus(302);
        $this->assertDatabaseHas('messages', [
            'id' => $message->id
        ]);
    }

    /** @test */
    public function super_admin_can_view_conversation_with_user()
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_admin');

        $user = User::factory()->create();

        $message = Message::factory()->create([
            'from_user_id' => $superAdmin->id,
            'to_user_id' => $user->id,
            'body' => 'Admin message'
        ]);

        $result = $this->actingAs($superAdmin)->get("/messages/conversation/{$user->id}");

        $result->assertStatus(200);
        $result->assertSee('Admin message');
        $result->assertSee($user->name);
    }
}
