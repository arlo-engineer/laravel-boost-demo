<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('タスク管理') }}
            </h2>
            <a href="{{ route('tasks.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                新規タスク作成
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6">
                    <x-alert type="success" :message="session('success')" />
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6">
                    <x-alert type="error" :message="session('error')" />
                </div>
            @endif

            <!-- フィルター -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">フィルター</h3>
                    
                    <form method="GET" action="{{ route('tasks.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- ステータスフィルター -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ステータス</label>
                                <select name="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">全て</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>保留中</option>
                                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>進行中</option>
                                    <option value="review" {{ request('status') === 'review' ? 'selected' : '' }}>レビュー中</option>
                                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>完了</option>
                                </select>
                            </div>

                            <!-- 優先度フィルター -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">優先度</label>
                                <select name="priority" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">全て</option>
                                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>低</option>
                                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>中</option>
                                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>高</option>
                                    <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>緊急</option>
                                </select>
                            </div>

                            <!-- チームフィルター -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">チーム</label>
                                <select name="team_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">全てのチーム</option>
                                    @foreach($teams as $team)
                                        <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>
                                            {{ $team->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- 担当者フィルター -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">担当者</label>
                                <select name="assigned_to" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">全ての担当者</option>
                                    @foreach($teamMembers as $member)
                                        <option value="{{ $member->id }}" {{ request('assigned_to') == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="overdue" value="1" {{ request('overdue') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">期限切れのみ</span>
                            </label>
                        </div>

                        <div class="flex space-x-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                フィルター適用
                            </button>
                            <a href="{{ route('tasks.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                リセット
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- タスクリスト -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($tasks->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            タイトル
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            ステータス
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            優先度
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            担当者
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            チーム
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            期限
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            操作
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($tasks as $task)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <a href="{{ route('tasks.show', $task) }}" class="hover:text-blue-600">
                                                        {{ $task->title }}
                                                    </a>
                                                </div>
                                                @if($task->description)
                                                    <div class="text-sm text-gray-500 truncate max-w-xs">
                                                        {{ Str::limit($task->description, 50) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <x-status-badge :status="$task->status" />
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <x-priority-indicator :priority="$task->priority" />
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $task->assignedTo?->name ?? '未割当' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $task->team->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($task->due_date)
                                                    <span class="{{ $task->due_date < now()->toDateString() && in_array($task->status, ['pending', 'in_progress', 'review']) ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                                        {{ $task->due_date->format('Y/m/d') }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-500">未設定</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:text-indigo-900">
                                                    編集
                                                </a>
                                                <button 
                                                    x-data="{}" 
                                                    @click="if(confirm('本当に削除しますか？')) { document.getElementById('delete-form-{{ $task->id }}').submit(); }"
                                                    class="text-red-600 hover:text-red-900"
                                                >
                                                    削除
                                                </button>
                                                <form id="delete-form-{{ $task->id }}" action="{{ route('tasks.destroy', $task) }}" method="POST" class="hidden">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- ページネーション -->
                        <div class="mt-6">
                            {{ $tasks->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-gray-500 text-lg mb-4">タスクが見つかりませんでした</div>
                            <a href="{{ route('tasks.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                最初のタスクを作成
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>