<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('KIU Student Task Manager') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-950 min-h-screen text-slate-300">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl">
                <h3 class="text-md font-medium text-slate-400 mb-4 uppercase tracking-wider">Create a New Task</h3>

                <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <input type="text" name="title" placeholder="Task Title" required
                               class="w-full rounded-xl bg-slate-950 border-slate-800 focus:border-indigo-500 focus:ring-indigo-500 text-slate-100 placeholder-slate-600 px-4 py-3 text-sm transition">
                    </div>

                    <div>
                        <textarea name="description" placeholder="Add a description..." rows="3"
                                  class="w-full rounded-xl bg-slate-950 border-slate-800 focus:border-indigo-500 focus:ring-indigo-500 text-slate-100 placeholder-slate-600 px-4 py-3 text-sm transition"></textarea>
                    </div>

                    <div class="flex flex-col md:flex-row gap-4 items-start md:items-center justify-between pt-2">
                        <div class="w-full md:w-1/3">
                            <label class="block text-xs font-medium text-slate-500 mb-1">Due Date</label>
                            <input type="date" name="due_date"
                                   class="w-full rounded-xl bg-slate-950 border-slate-800 focus:border-indigo-500 focus:ring-indigo-500 text-slate-300 px-4 py-2 text-sm transition">
                        </div>

                        <div class="w-full md:w-2/3">
                            <label class="block text-xs font-medium text-slate-500 mb-1">Assign Tags</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($tags as $tag)
                                    <label class="inline-flex items-center bg-slate-950 border border-slate-800/80 px-3 py-1.5 rounded-lg cursor-pointer hover:border-indigo-500/50 transition">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}"
                                               class="rounded text-indigo-600 focus:ring-indigo-500 bg-slate-900 border-slate-800 mr-2 h-4 w-4">
                                        <span class="text-xs text-slate-300">{{ $tag->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Upload Attachment (PDF, Images, Zip - Max 5MB)</label>
                        <input type="file" name="attachment"
                               class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/10 file:text-indigo-400 hover:file:bg-indigo-600/20 file:cursor-pointer cursor-pointer bg-slate-950 border border-slate-800 rounded-xl p-1">
                    </div>

                    <div class="flex justify-end border-t border-slate-800/60 pt-4 mt-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm py-2.5 px-6 rounded-xl transition shadow-lg shadow-indigo-600/10">
                            Add Task
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl shadow-xl">
                <h3 class="text-xs font-semibold text-slate-400 mb-3 uppercase tracking-wider">Create Custom Tag</h3>
                <form action="{{ route('tags.store') }}" method="POST" class="flex items-center gap-3">
                    @csrf
                    <div class="flex-1">
                        <input type="text" name="name" placeholder="Tag Name (e.g. Calculus, Database, Lab)" required
                               class="w-full rounded-xl bg-slate-950 border-slate-800 focus:border-indigo-500 focus:ring-indigo-500 text-slate-100 placeholder-slate-600 px-3 py-2 text-xs transition">
                    </div>
                    <div class="flex items-center gap-2 bg-slate-950 border border-slate-800 rounded-xl px-3 py-1.5">
                        <label class="text-xs text-slate-500 cursor-pointer select-none">Color:</label>
                        <input type="color" name="color" value="#6366f1" class="w-6 h-6 rounded bg-transparent border-0 cursor-pointer">
                    </div>
                    <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-slate-200 font-medium text-xs py-2 px-4 rounded-xl transition shrink-0">
                        Create Tag
                    </button>
                </form>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl shadow-md">
                <form action="{{ route('tasks.index') }}" method="GET" class="flex flex-wrap items-end gap-4">

                    <div class="w-full sm:w-auto flex-1 min-w-[150px]">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Filter by Status</label>
                        <select name="status" onchange="this.form.submit()"
                                class="w-full rounded-xl bg-slate-950 border-slate-800 focus:border-indigo-500 focus:ring-indigo-500 text-xs text-slate-300 py-2 px-3">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>

                    <div class="w-full sm:w-auto flex-1 min-w-[150px]">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Filter by Tag</label>
                        <select name="tag_id" onchange="this.form.submit()"
                                class="w-full rounded-xl bg-slate-950 border-slate-800 focus:border-indigo-500 focus:ring-indigo-500 text-xs text-slate-300 py-2 px-3">
                            <option value="">All Tags</option>
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if(request('status') || request('tag_id'))
                        <div class="pt-2 sm:pt-0">
                            <a href="{{ route('tasks.index') }}" class="inline-block text-xs text-rose-400 hover:text-rose-300 font-medium transition py-2 px-1">
                                Clear Filters ×
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="space-y-3">
                <h3 class="text-md font-medium text-slate-400 uppercase tracking-wider pl-1">Your Workspace</h3>

                @forelse($tasks as $task)
                    <div class="bg-slate-900 border border-slate-800/70 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 transition hover:border-slate-700/50 shadow-md">
                        <div class="space-y-2 w-full sm:w-auto">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 id="task-title-{{ $task->id }}"
                                    class="text-base font-bold text-slate-100 tracking-tight {{ $task->status == 'done' ? 'line-through text-slate-500 font-medium' : '' }}">
                                    {{ $task->title }}
                                </h4>

                                <div class="inline-flex gap-1.5">
                                    @foreach($task->tags as $tag)
                                        <span class="px-2 py-0.5 text-[11px] font-bold rounded-md uppercase tracking-wider border transition-all"
                                              style="background-color: {{ $tag->color }}15; border-color: {{ $tag->color }}; color: {{ $tag->color }};">
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            @if($task->description)
                                <p class="text-sm text-slate-400 max-w-2xl leading-relaxed">
                                    {{ $task->description }}
                                </p>
                            @endif

                            @if($task->attachment_path)
                                <div class="pt-1">
                                    <a href="{{ asset('storage/' . $task->attachment_path) }}" target="_blank"
                                       class="inline-flex items-center text-xs font-medium text-indigo-400 hover:text-indigo-300 bg-slate-950/60 hover:bg-slate-950 px-3 py-1.5 border border-slate-800/80 rounded-xl transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0019 16V8a1 1 0 00-1.6-.8l-5.334 4z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0011 16V8a1 1 0 00-1.6-.8l-5.334 4z" />
                                        </svg>
                                        {{ $task->attachment_original_name ?? 'Download Attachment' }}
                                    </a>
                                </div>
                            @endif

                            <div class="flex items-center text-xs text-slate-500 gap-2 pt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Deadline: {{ $task->due_date ?? 'No deadline' }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 border-t border-slate-800/40 sm:border-t-0 pt-3 sm:pt-0 justify-end shrink-0">
                            <form action="{{ route('tasks.update', $task) }}" method="POST" class="status-toggle-form" data-task-id="{{ $task->id }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="title" value="{{ $task->title }}">

                                <button type="submit" id="status-btn-{{ $task->id }}"
                                        class="status-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $task->status == 'done' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hover:bg-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20 hover:bg-amber-500/20' }}">
                                    {{ ucfirst($task->status) }}
                                </button>
                            </form>

                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                                @csrf @method('DELETE')
                                <button class="p-1.5 text-slate-500 hover:text-rose-400 rounded-lg hover:bg-rose-500/5 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-slate-900 border border-slate-800 border-dashed rounded-2xl">
                        <p class="text-sm text-slate-500">No tasks matched your filter criteria.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.status-toggle-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // Stop full document reload/blink

            const taskId = this.getAttribute('data-task-id');
            const button = document.getElementById(`status-btn-${taskId}`);
            const title = document.getElementById(`task-title-${taskId}`);
            const url = this.getAttribute('action');

            const currentStatus = button.textContent.trim().toLowerCase();
            const nextStatus = currentStatus === 'done' ? 'pending' : 'done';

            const formData = new FormData(this);
            formData.set('status', nextStatus);

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.ok) {
                    if (nextStatus === 'done') {
                        button.textContent = 'Done';
                        button.className = 'status-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hover:bg-emerald-500/20';
                        title.classList.add('line-through', 'text-slate-500', 'font-medium');
                    } else {
                        button.textContent = 'Pending';
                        button.className = 'status-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition bg-amber-500/10 text-amber-400 border border-amber-500/20 hover:bg-amber-500/20';
                        title.classList.remove('line-through', 'text-slate-500', 'font-medium');
                    }
                } else {
                    alert('Something went wrong updating the task status.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
});
</script>
