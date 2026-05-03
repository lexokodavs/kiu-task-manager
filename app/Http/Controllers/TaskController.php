<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // READ: Display all tasks
    public function index(Request $request)
    {
        $query = \App\Models\Task::query();

        // Filtering logic
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // CREATE: Store the new task
    public function store(Request $request)
    {
        // 1. Validate the data (Important for those "Clean Code" points!)
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'deadline' => 'nullable|date',
        ]);

        // 2. Create the task in the database
        // Note: status will default to 'pending' because of your migration
        \App\Models\Task::create($validated);

        // 3. Redirect back to the index page with a success message
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    // UPDATE: Toggle status between pending and done
    public function update(Task $task)
    {
        $task->status = ($task->status === 'pending') ? 'done' : 'pending';
        $task->save();

        return redirect()->back()->with('success', 'Status updated!');
    }

    // DELETE: Remove the task
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted!');
    }
}
