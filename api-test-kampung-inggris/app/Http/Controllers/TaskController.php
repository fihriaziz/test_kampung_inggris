<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function list()
    {
        $tasks = Task::all();
        return response()->json([
            'message' => 'Tasks retrieved successfully',
            'data' => $tasks
        ], 200);
    }

    public function show($id)
    {
        $task = Task::findOrFail($id);
        if(!empty($task)) {
            return response()->json([
                'message' => 'Get detail task successfully',
                'data' => $task
            ], 200);
        }
        return response()->json(['message' => 'Task not found'], 404);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $request->description,
            'status' => '0',
            'user_id' => $request->user_id
        ], 201);

        if($task) {
            return response()->json([
                'message' => 'Task created successfully',
                'task' => $task
            ], 201);
        }

    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        if(!empty($task)) {
            $task->update([
                'title' => $validated['title'],
                'description' => $request->description,
                'status' => $request->status,
                'user_id' => $request->user_id
            ]);

            return response()->json([
                    'message' => 'Task updated successfully',
                    'task' => $task
                ], 201);
        } else {
            return response()->json([
                    'message' => 'Task not found'
                ], 404);
        }
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        if(!empty($task)) {
            $task->delete();
            return response()->json([
                'message' => 'Task deleted successfully'
            ], 200);
        }
        return response()->json([
            'message' => 'Task not found'
        ], 404);
    }
}
