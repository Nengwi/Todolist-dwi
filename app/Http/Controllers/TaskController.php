<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET all tasks
    public function index()
    {
        $tasks = Task::orderBy('priority')->latest()->get();
           return response()->json(data: $tasks);
    }

    // SHOW ONE TASK
    public function show(Task $task)
    {
        return response()->json(data: $task);
    }

    // CREATE TASK
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'nullable|integer|between:1,3',
            'due_date' => 'nullable|date',
        ]);

        $task = Task::create([
            'name' => $validatedData['name'],
            'priority' => $validatedData['priority'] ?? 3,
            'due_date' => $validatedData['due_date'] ?? null,
            'status' => false,
        ]);

        return response()->json($task, 201);
    }

    // UPDATE TASK
    public function update(Request $request, Task $task)
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'priority' => 'nullable|integer|between:1,3',
            'due_date' => 'nullable|date',
            'status' => 'sometimes|boolean',
        ]);

        $task->update($validatedData);

        return response()->json($task);
    }

    // DELETE TASK
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(data:null, status: 204);
    }

    // MARK TASK AS COMPLETED
    public function complete(Task $task)
    {
        $task->update(['status' => true]);

        return response()->json(data:null, status:204);
    }
}
