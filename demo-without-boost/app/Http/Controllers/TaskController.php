<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::with(['team', 'assignedTo', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        $teams = Auth::user()->teams;
        $users = collect();

        return view('tasks.create', compact('teams', 'users'));
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $task = Task::create($request->validated());

        return redirect()->route('tasks.index')
            ->with('success', 'タスクが正常に作成されました。');
    }

    public function show(Task $task): View
    {
        $task->load(['team', 'assignedTo', 'createdBy']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $teams = Auth::user()->teams;
        $users = $task->team ? $task->team->users : collect();

        return view('tasks.edit', compact('task', 'teams', 'users'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()->route('tasks.show', $task)
            ->with('success', 'タスクが正常に更新されました。');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'タスクが正常に削除されました。');
    }

    public function getTeamMembers(Team $team)
    {
        return response()->json($team->users()->select('id', 'name')->get());
    }
}
