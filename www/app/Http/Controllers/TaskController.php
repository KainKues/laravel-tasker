<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks;
        return response()->json($tasks);
    }

    public function create(TaskRequest $request)
    {
        $validated=$request->validated();
        $task = Task::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);
        return response()->json($task);

    }

    public function delete(Request $request, string $id)
    {
        $task = $request->user()->tasks()->findOrFail($id);

        $task->delete();
        return response()->json([
            'message' => 'Задача удалена'
        ]);
    }
}
