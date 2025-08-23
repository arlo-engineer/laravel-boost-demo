<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['assignedTo', 'createdBy', 'team']);

        // フィルタリング
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $tasks = $query->latest()->paginate(15)->withQueryString();

        // フィルタ用データ
        $teams = auth()->user()->teams;
        $teamMembers = [];
        
        if ($teams->isNotEmpty()) {
            $teamIds = $teams->pluck('id');
            $teamMembers = \App\Models\User::whereHas('teams', function ($query) use ($teamIds) {
                $query->whereIn('teams.id', $teamIds);
            })->get();
        }

        return view('tasks.index', compact('tasks', 'teamMembers'));
    }

    public function create()
    {
        $teams = auth()->user()->teams;
        $teamMembers = [];
        
        if ($teams->isNotEmpty()) {
            $teamIds = $teams->pluck('id');
            $teamMembers = \App\Models\User::whereHas('teams', function ($query) use ($teamIds) {
                $query->whereIn('teams.id', $teamIds);
            })->get();
        }

        return view('tasks.create', compact('teams', 'teamMembers'));
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create(array_merge(
            $request->validated(),
            ['created_by' => auth()->id()]
        ));

        return redirect()->route('tasks.show', $task)
            ->with('success', 'タスクが正常に作成されました。');
    }

    public function show(Task $task)
    {
        $task->load(['assignedTo', 'createdBy', 'team']);
        
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        if ($task->status === 'completed') {
            return redirect()->route('tasks.show', $task)
                ->with('error', '完了したタスクは編集できません。');
        }

        $teams = auth()->user()->teams;
        $teamMembers = [];
        
        if ($teams->isNotEmpty()) {
            $teamIds = $teams->pluck('id');
            $teamMembers = \App\Models\User::whereHas('teams', function ($query) use ($teamIds) {
                $query->whereIn('teams.id', $teamIds);
            })->get();
        }

        return view('tasks.edit', compact('task', 'teams', 'teamMembers'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return redirect()->route('tasks.show', $task)
            ->with('success', 'タスクが正常に更新されました。');
    }

    public function destroy(Task $task)
    {
        if ($task->status === 'completed') {
            return redirect()->route('tasks.index')
                ->with('error', '完了したタスクは削除できません。');
        }

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'タスクが正常に削除されました。');
    }
}
