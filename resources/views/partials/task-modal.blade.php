<div class="modal" id="task-modal" role="dialog" aria-modal="true" aria-labelledby="task-modal-title">
    <div class="modal-backdrop"></div>
    <div class="modal-panel">
        <div class="modal-head">
            <h3 id="task-modal-title">New task</h3>
            <button type="button" class="close-x" data-modal-close aria-label="Close">×</button>
        </div>

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="modal-body">
                @include('partials.task-fields', ['task' => null, 'categories' => $sidebarCategories ?? collect()])
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Add task</button>
            </div>
        </form>
    </div>
</div>
