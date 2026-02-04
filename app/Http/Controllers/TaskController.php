<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('search');
        
        if ($query) {
            $allTasks = Task::where('user_id', auth()->id())
                            ->where(function($q) use ($query) {
                                $q->where('title', 'like', '%' . $query . '%')
                                  ->orWhere('description', 'like', '%' . $query . '%');
                            })
                            ->get();
        } else {
            $allTasks = Task::where('user_id', auth()->id())->get();
        }
        
        $tasksTodo = $allTasks->where('status', 'todo');
        $tasksInprogress = $allTasks->where('status', 'in_progress');
        $tasksDone = $allTasks->where('status', 'done');

        $totalTasks = count($allTasks);
        $totalDone = count($tasksDone);
        $totalInprogress = count($tasksInprogress);
        $totalTodo = count($tasksTodo);
        
        return view('dashboard', compact('tasksTodo','tasksInprogress','tasksDone','totalTasks','totalTodo','totalInprogress','totalDone'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'status' => 'required|in:todo,in_progress,done',
            'importance' => 'required|in:low,medium,high',
            'deadline' => 'required|date:Y-m-d|after:2020-12-31',
        ]);
        
        $validated['user_id'] = auth()->id();
        
        Task::create($validated);
        return redirect()->back();
    }

    public function destroy($id) {
        Task::where('user_id', auth()->id())->findOrFail($id)->delete();
        return redirect()->back();
    }

    public function update($id, Request $request) {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        $task->update($request->all());
        return redirect()->back();
    }

    public function updateStatus($id, Request $request) {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done'
        ]);
        
        $task->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }
}
