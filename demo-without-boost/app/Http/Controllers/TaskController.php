<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $query = Task::with(['team', 'assignedTo', 'createdBy']);
        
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
        
        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }
        
        if ($request->boolean('overdue')) {
            $query->overdue();
        }
        
        // ソート
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);
        
        $tasks = $query->paginate(15)->appends($request->query());
        
        // フィルタ用のデータ
        $userTeamIds = Auth::user()->teams()->pluck('teams.id');
        $teams = Team::whereIn('id', $userTeamIds)->get();
        $teamMembers = User::whereHas('teams', function ($query) use ($userTeamIds) {
            $query->whereIn('teams.id', $userTeamIds);
        })->get();
        
        return view('tasks.index', compact('tasks', 'teams', 'teamMembers'));
    }

    public function create(): View
    {
        $userTeamIds = Auth::user()->teams()->pluck('teams.id');
        $teams = Team::whereIn('id', $userTeamIds)->get();
        $teamMembers = User::whereHas('teams', function ($query) use ($userTeamIds) {
            $query->whereIn('teams.id', $userTeamIds);
        })->get();

        return view('tasks.create', compact('teams', 'teamMembers'));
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
        $userTeamIds = Auth::user()->teams()->pluck('teams.id');
        $teams = Team::whereIn('id', $userTeamIds)->get();
        $teamMembers = User::whereHas('teams', function ($query) use ($userTeamIds) {
            $query->whereIn('teams.id', $userTeamIds);
        })->get();

        return view('tasks.edit', compact('task', 'teams', 'teamMembers'));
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
