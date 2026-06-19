<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
public function index()
{
$tasks = Task::where('is_completed', false)->orderBy('due_date', 'asc')->get();
$pendingCount = $tasks->count();

return view('todos.index', compact('tasks', 'pendingCount'));
}

public function store(Request $request)
{
$request->validate([
'title' => 'required|string|max:255',
'priority' => 'required|in:Low,Medium,High',
'due_date' => 'required|date'
]);

Task::create([
'title' => $request->title,
'priority' => $request->priority,
'due_date' => $request->due_date,
'is_completed' => false
]);

return redirect()->route('tasks.index');
}

public function complete($id)
{
$task = Task::findOrFail($id);
$task->update(['is_completed' => true]);

return redirect()->route('tasks.index');
}
}