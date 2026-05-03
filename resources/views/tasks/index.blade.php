<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KIU Student Task Manager</title>
    <!-- Simple Bootstrap for the UI/UX points -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="mb-4">KIU Task Manager</h1>

        <!-- Form to Create Tasks (CRUD: Create) -->
        <div class="card card-body mb-4 shadow-sm">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Task Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Add Task</button>
			</form>
		</div>
		<div class="mb-3">
			<a href="{{ route('tasks.index') }}" class="btn btn-sm btn-secondary">All</a>
			<a href="{{ route('tasks.index', ['status' => 'pending']) }}" class="btn btn-sm btn-warning">Pending</a>
			<a href="{{ route('tasks.index', ['status' => 'done']) }}" class="btn btn-sm btn-success">Done</a>
		</div><!-- List to Display Tasks (CRUD: Read) -->
		<div class="list-group shadow-sm">
            @forelse($tasks as $task)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <!-- Title with conditional strike-through for 'done' tasks -->
                        <h5 class="mb-1" style="{{ $task->status == 'done' ? 'text-decoration: line-through;' : '' }}">
                            {{ $task->title }}
                        </h5>
                        <p class="mb-1 text-muted">{{ $task->description }}</p>
                        <small>
                            Due: {{ $task->deadline }} |
                            Status: <span class="badge {{ $task->status == 'done' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($task->status) }}
                            </span>
                        </small>
                    </div>

                    <!-- Action Buttons: Update and Delete -->
                    <div class="d-flex gap-2">
                        <!-- Toggle Status Button (CRUD: Update) -->
                        <form action="{{ route('tasks.update', $task) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $task->status == 'done' ? 'btn-outline-secondary' : 'btn-success' }}">
                                {{ $task->status == 'done' ? 'Undo' : 'Done' }}
                            </button>
                        </form>

                        <!-- Delete Button (CRUD: Delete) -->
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="list-group-item text-center py-4">
                    <p class="text-muted mb-0">No tasks found. Add one above to get started!</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
