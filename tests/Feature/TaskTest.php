<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tasks', ['title' => 'مهمة جديدة']);

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'مهمة جديدة',
            'is_done' => false,
        ]);
    }

    public function test_user_only_sees_their_own_tasks(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();
        Task::factory()->for($me)->create(['title' => 'بتاعتي']);
        Task::factory()->for($other)->create(['title' => 'بتاعت حد تاني']);

        $this->actingAs($me)->get('/tasks')
            ->assertSee('بتاعتي')
            ->assertDontSee('بتاعت حد تاني');
    }

    public function test_user_can_toggle_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['is_done' => false]);

        $this->actingAs($user)->patch("/tasks/{$task->id}/toggle");

        $this->assertTrue($task->fresh()->is_done);
    }

    public function test_user_can_delete_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $this->actingAs($user)->delete("/tasks/{$task->id}");

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_user_cannot_touch_others_task(): void
    {
        $me = User::factory()->create();
        $task = Task::factory()->for(User::factory())->create();

        $this->actingAs($me)->delete("/tasks/{$task->id}")->assertForbidden();
    }
}
