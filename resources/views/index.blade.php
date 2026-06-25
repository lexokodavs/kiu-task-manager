<ul class="list-group">
        @foreach($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong style="{{ $task->status == 'done' ? 'text-decoration: line-through' : '' }}">
                        {{ $task->title }}
                    </strong>

                    @if($task->description)
                        <p class="text-muted mb-1 small" style="margin-top: 4px;">
                            {{ $task->description }}
                        </p>
                    @endif

                    <div class="mb-1" style="margin-top: 6px;">
                        @foreach($task->tags as $tag)
                            <span class="badge bg-secondary me-1">{{ $tag->name }}</span>
                        @endforeach
                    </div>

                    <small class="text-muted d-block" style="margin-top: 4px;">
                        Deadline: {{ $task->due_date ?? 'No deadline' }}
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm {{ $task->status == 'done' ? 'btn-success' : 'btn-warning' }}">
                            {{ ucfirst($task->status) }}
                        </button>
                    </form>

                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endsection
