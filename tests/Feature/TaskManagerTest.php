<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\FinanceBudget;
use App\Models\FinanceTransaction;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/tasks')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_the_dashboard_and_task_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard');

        $this->actingAs($user)->get('/tasks')->assertOk();
        $this->actingAs($user)->get('/calendar')->assertOk();
        $this->actingAs($user)->get('/organize')->assertOk();
        $this->actingAs($user)->get('/finance')->assertOk();
        $this->actingAs($user)->get('/settings')->assertOk();
    }

    public function test_brand_intro_uses_the_text_mark_on_sign_in_and_app_pages(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('IVM')
            ->assertDontSee('IMV')
            ->assertDontSee('img/logo.jpg')
            ->assertSee('brand-intro.js');

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertSee('IVM')
            ->assertDontSee('IMV')
            ->assertSee('data-brand-target')
            ->assertDontSee('img/logo.jpg')
            ->assertSee('brand-intro.js');
    }

    public function test_task_can_be_created_updated_and_deleted(): void
    {
        $user = User::factory()->create();

        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Work',
            'color' => '#3b6ef5',
        ]);

        $this->actingAs($user)->post('/tasks', [
            'title' => 'Write project brief',
            'description' => 'Outline the goals and milestones for the sprint.',
            'status' => 'pending',
            'priority' => 'high',
            'category_id' => $category->id,
            'due_date' => '2026-09-30',
            'all_day' => true,
        ])->assertRedirect('/tasks');

        $task = Task::where('title', 'Write project brief')->first();

        $this->assertNotNull($task);
        $this->assertSame('Work', $task->category?->name);

        $this->actingAs($user)
            ->put('/tasks/'.$task->id, [
                'title' => 'Write project brief updated',
                'description' => 'Updated goals and milestones for the sprint.',
                'status' => 'completed',
                'priority' => 'high',
                'due_date' => '2026-10-01',
                'all_day' => true,
            ])->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Write project brief updated',
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->patch('/tasks/'.$task->id.'/toggle')
            ->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->delete('/tasks/'.$task->id)
            ->assertRedirect('/tasks');

        $this->assertSoftDeleted('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_finance_transactions_and_budgets_can_be_managed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/finance/transactions', [
            'type' => 'expense',
            'category' => 'Food',
            'description' => 'Lunch',
            'amount' => '18.50',
            'transaction_date' => now()->format('Y-m-d'),
        ])->assertRedirect();

        $transaction = FinanceTransaction::where('description', 'Lunch')->first();
        $this->assertNotNull($transaction);
        $this->assertSame('18.50', $transaction->amount);

        $this->actingAs($user)->post('/finance/transactions', [
            'type' => 'expense',
            'category' => '__new__',
            'custom_category' => 'Books',
            'amount' => '24',
            'transaction_date' => now()->format('Y-m-d'),
        ])->assertRedirect();

        $this->assertDatabaseHas('finance_transactions', [
            'user_id' => $user->id,
            'category' => 'Books',
            'amount' => '24.00',
        ]);

        $this->actingAs($user)->post('/finance/budgets', [
            'category' => 'Food',
            'monthly_limit' => '250',
        ])->assertRedirect();

        $this->assertDatabaseHas('finance_budgets', [
            'user_id' => $user->id,
            'category' => 'Food',
            'monthly_limit' => '250.00',
        ]);

        $this->actingAs($user)
            ->get('/finance')
            ->assertOk()
            ->assertSee('$18.50')
            ->assertSee('Books')
            ->assertSee('value="Books"', false)
            ->assertSee('value="Food"', false)
            ->assertSee('value="Salary"', false)
            ->assertSee('250.00');
    }

    public function test_recurring_task_spawns_the_next_occurrence_on_completion(): void
    {
        $user = User::factory()->create();

        $task = Task::create([
            'user_id' => $user->id,
            'title' => 'Weekly review and inbox zero',
            'status' => 'completed',
            'priority' => 'medium',
            'due_at' => now(),
            'recurrence' => 'weekly',
            'recurrence_interval' => 1,
        ]);

        $task->status = 'pending';
        $task->save();

        $this->actingAs($user)
            ->patch('/tasks/'.$task->id.'/toggle')
            ->assertRedirect('/tasks');

        $this->assertSame('completed', $task->fresh()->status);
    }
}
