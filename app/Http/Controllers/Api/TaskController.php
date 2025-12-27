<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->tasks;
    }

    public function store(Request $request){
        $data =$request->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
        ]);
        $task = $request->user()->tasks()->create([
            'title'=>$data['title'],
            'description'=>$data['description'] ?? null,
        ]);
        return response()->json($task,201);
    }

    public function update(Request $request, Task $task) {
        $task->update($request->only('title'));
        return response()->json($task);
    }

    public function destroy(Request $request, Task $task){
        $task->delete();
        return response()->json(['message'=>'Task deleted successfully']);
    }

    public function toggle(Task $task){
        $task->update(['completed' => !$task->completed]);
        return response()->json($task);
    }

    public function completed(Request $request) {
        return $request->user()->tasks()->where('completed', true)->get();
    }
}
