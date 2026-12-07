<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@taskline.test'],
            [
                'name' => 'Jessika Ardelia',
                'password' => 'password',
                'theme' => 'light',
                'reminders_enabled' => true,
            ],
        );

        $categories = collect([
            'Work' => '#3b6ef5',
            'Personal' => '#f5c518',
            'Errands' => '#18a06a',
            'Studio' => '#8b5cf6',
        ])->map(fn ($color, $name) => $user->categories()->create([
            'name' => $name,
            'color' => $color,
        ]));

        $tags = collect(['deep-work', 'client', 'quick', 'review', 'waiting'])
            ->map(fn ($name) => $user->tags()->create(['name' => $name]))
            ->keyBy('name');

        $tasks = [
            // Today
            ['Ship the pricing page copy', 'Work', 'urgent', 'in_progress', 0, ['deep-work', 'client'],
                'Final pass on headlines and the FAQ block. Legal needs the disclaimer line.', ['Headline options', 'FAQ answers', 'Disclaimer line']],
            ['Review pull request #412', 'Work', 'high', 'pending', 0, ['review'], null, ['Read the diff', 'Leave comments']],
            ['Pick up the framed prints', 'Errands', 'medium', 'pending', 0, ['quick'], null, []],

            // Tomorrow / this week
            ['Draft Q1 retainer proposal', 'Work', 'high', 'pending', 1, ['client', 'deep-work'], 'Include the new scope table and the 12-month option.', ['Scope table', 'Pricing tiers']],
            ['Book dentist appointment', 'Personal', 'low', 'pending', 2, ['quick'], null, []],
            ['Sync with the design team', 'Work', 'medium', 'pending', 2, ['client'], 'Agenda: component library, review cadence.', []],
            ['Renew domain and SSL', 'Errands', 'high', 'pending', 3, ['waiting'], null, []],
            ['Write the monthly newsletter', 'Studio', 'medium', 'pending', 4, ['deep-work'], null, ['Outline', 'First draft', 'Proofread']],
            ['Quarterly tax folder', 'Personal', 'urgent', 'pending', 5, [], 'Receipts are in the shared drive.', []],
            ['Plan the studio shoot', 'Studio', 'medium', 'pending', 6, ['client'], null, []],

            // Overdue
            ['Send invoice #2026-041', 'Work', 'urgent', 'pending', -2, ['client'], null, []],
            ['Return the loaner lens', 'Errands', 'high', 'pending', -4, ['quick'], null, []],
            ['Update the portfolio case study', 'Studio', 'low', 'pending', -1, ['deep-work'], null, []],

            // Recurring
            ['Weekly review and inbox zero', 'Work', 'medium', 'pending', 0, ['review'], 'Close the week: review open loops, plan Monday.', []],
            ['Water the plants', 'Personal', 'low', 'pending', 1, [], null, []],

            // Completed in the last week (drives the chart)
            ['Send the signed contract', 'Work', 'high', 'completed', -1, ['client'], null, []],
            ['Fix the mobile nav overflow', 'Work', 'medium', 'completed', -1, ['quick'], null, []],
            ['Order the new monitor arm', 'Errands', 'low', 'completed', -2, [], null, []],
            ['Rewrite the onboarding email', 'Studio', 'medium', 'completed', -3, ['deep-work'], null, []],
            ['Back up the archive drive', 'Personal', 'medium', 'completed', -4, [], null, []],
            ['Prep the client moodboard', 'Studio', 'high', 'completed', -5, ['client', 'review'], null, []],
            ['Pay the electricity bill', 'Errands', 'high', 'completed', -6, [], null, []],
            ['Clean up the component tokens', 'Work', 'low', 'completed', -6, ['deep-work'], null, []],
        ];

        foreach ($tasks as [$title, $category, $priority, $status, $dueOffset, $tagNames, $notes, $subtasks]) {
            $dueAt = Carbon::today()->addDays($dueOffset)->setTime(9, 0);

            $task = Task::create([
                'user_id' => $user->id,
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'description' => $notes,
                'status' => 'pending',
                'priority' => $priority,
                'due_at' => $dueAt,
                'all_day' => true,
            ]);

            foreach ($subtasks as $index => $subtask) {
                $task->subtasks()->create([
                    'title' => $subtask,
                    'position' => $index,
                    'is_done' => $index === 0 && $status !== 'pending',
                ]);
            }

            $task->tags()->sync(
                collect($tagNames)
                    ->map(fn ($name) => $tags->firstWhere('name', $name)?->id)
                    ->filter()
                    ->all()
            );

            if ($status === 'completed') {
                $task->forceFill([
                    'status' => 'completed',
                    'completed_at' => Carbon::today()->addDays($dueOffset)->setTime(15, 30),
                ])->save();
            } else {
                $task->update(['status' => $status]);
            }
        }

        Task::where('title', 'Weekly review and inbox zero')->update([
            'recurrence' => 'weekly',
            'recurrence_interval' => 1,
            'due_at' => Carbon::today()->setTime(17, 0),
        ]);

        Task::where('title', 'Water the plants')->update(['recurrence' => 'daily']);

        Task::where('title', 'Ship the pricing page copy')->update([
            'remind_at' => now()->addMinutes(20),
        ]);

        $user->notifications()->create([
            'title' => 'Welcome to taskline',
            'body' => 'Your demo workspace is ready. Start with today’s list.',
        ]);
    }
}
