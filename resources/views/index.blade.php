@extends('layouts.app')

@section('content')
    <h1>KIU Student Task Manager</h1>

    <!-- Create Task Form -->
    <form action="{{ route('tasks.store') }}" method="POST" class="card card-body mb-4">
        @csrf
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Task Title" required>
        </div>
        <div class="mb-3">
            <textarea name="description" class="form-control" placeholder="Description"></textarea>
        </div>
        <div class="mb-3">
            <input type="date" name="deadline" class="form-control">
        </div>
        <button class="btn btn-primary">Add Task</button>
    </form>

    <!-- Task List -->
    <ul class="list-group">
        @foreach($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong style="{{ $task->status == 'done' ? 'text-decoration: line-through' : '' }}">
                        {{ $task->title }}
                    </strong>
                    <small class="text-muted d-block">Deadline: {{ $task->deadline }}</small>
                </div>

                <div class="d-flex gap-2">
                    <!-- Toggle Status -->
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm {{ $task->status == 'done' ? 'btn-success' : 'btn-warning' }}">
                            {{ ucfirst($task->status) }}
                        </button>
                    </form>

                    <!-- Delete -->
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endsection
