<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // 💡 IMPORTED THE STORAGE FACADE

class TaskController extends Controller
{
    /**
     * Display a listing of the resource with dynamic filters.
     */
    public function index(Request $request)
    {
        $query = Auth::user()->tasks()->with('tags');

        if ($request->has('status') && in_array($request->status, ['pending', 'done'])) {
            $query->where('status', $request->status);
        }

        if ($request->has('tag_id') && !empty($request->tag_id)) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag_id);
            });
        }

        $tasks = $query->latest()->get();
        $tags = Tag::all();

        return view('tasks.index', compact('tasks', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg,zip|max:5120', // 💡 Validate max 5MB files
        ]);

        $attachmentPath = null;
        $originalName = null;

        // 💡 Handle physical file upload stream if present
        if ($request->hasFile('attachment')) {
            // Save file into a secure private directory inside 'storage/app/public/attachments'
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
            // Keep track of original name for clean UI download strings
            $originalName = $request->file('attachment')->getClientOriginalName();
        }

        // Create the task linked to the authenticated user
        $task = Auth::user()->tasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_original_name' => $originalName,
        ]);

        if (!empty($validated['tags'])) {
            $task->tags()->sync($validated['tags']);
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:pending,done',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // 💡 Clean up disk memory: Delete file from local storage if it exists before deleting database row
        if ($task->attachment_path) {
            Storage::disk('public')->delete($task->attachment_path);
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
}
