<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\XlsxWriter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function pdf(Request $request)
    {
        $tasks = $this->tasks($request);

        $pdf = Pdf::loadView('exports.tasks-pdf', [
            'tasks' => $tasks,
            'user' => $request->user(),
            'generatedAt' => now(),
            'summary' => [
                'total' => $tasks->count(),
                'done' => $tasks->where('status', 'completed')->count(),
                'overdue' => $tasks->filter->is_overdue->count(),
            ],
        ])->setPaper('a4', 'portrait');

        return $pdf->download('tasks-'.now()->format('Y-m-d').'.pdf');
    }

    public function excel(Request $request, XlsxWriter $writer): StreamedResponse
    {
        $tasks = $this->tasks($request);

        $rows = $tasks->map(fn (Task $task) => [
            $task->title,
            $task->status_label,
            $task->priority_label,
            $task->category?->name ?? '—',
            $task->due_at?->format('Y-m-d H:i') ?? '—',
            $task->due_at && $task->is_overdue ? 'Overdue' : ($task->due_at ? 'Scheduled' : 'No date'),
            $task->subtasks->count().' / '.$task->subtasks->where('is_done', true)->count(),
            $task->tags->pluck('name')->implode(', '),
            $task->recurrence_label ?? '—',
            $task->completed_at?->format('Y-m-d') ?? '—',
        ]);

        $binary = $writer->build(
            ['Task', 'Status', 'Priority', 'Category', 'Due', 'Timing', 'Subtasks (done/total)', 'Tags', 'Repeats', 'Completed'],
            $rows,
            [44, 14, 12, 18, 18, 12, 20, 26, 16, 14]
        );

        return response()->streamDownload(
            fn () => print $binary,
            'tasks-'.now()->format('Y-m-d').'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    public function csv(Request $request): StreamedResponse
    {
        $tasks = $this->tasks($request);

        return response()->streamDownload(function () use ($tasks) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Task', 'Status', 'Priority', 'Category', 'Due', 'Tags', 'Completed']);

            foreach ($tasks as $task) {
                fputcsv($out, [
                    $task->title,
                    $task->status_label,
                    $task->priority_label,
                    $task->category?->name,
                    $task->due_at?->format('Y-m-d H:i'),
                    $task->tags->pluck('name')->implode(', '),
                    $task->completed_at?->format('Y-m-d'),
                ]);
            }

            fclose($out);
        }, 'tasks-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function tasks(Request $request)
    {
        return Task::ownedBy($request->user())
            ->with(['category', 'tags', 'subtasks'])
            ->filter([
                'search' => $request->input('q'),
                'status' => $request->input('status'),
                'priority' => $request->input('priority'),
                'category' => $request->input('category'),
                'tag' => $request->input('tag'),
                'view' => $request->input('view'),
            ])
            ->sort($request->input('sort'))
            ->get();
    }
}
