<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('タスク詳細') }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    編集
                </a>
                <a href="{{ route('tasks.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    一覧に戻る
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6">
                    <x-alert type="success" :message="session('success')" />
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- タスクタイトルとメタ情報 -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h3>
                            <div class="flex items-center space-x-3">
                                <x-status-badge :status="$task->status" />
                                <x-priority-indicator :priority="$task->priority" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">チーム</h4>
                                <p class="text-sm text-gray-900">{{ $task->team->name }}</p>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">担当者</h4>
                                <p class="text-sm text-gray-900">
                                    @if($task->assignedTo)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $task->assignedTo->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-500">未割当</span>
                                    @endif
                                </p>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">作成者</h4>
                                <p class="text-sm text-gray-900">{{ $task->createdBy->name }}</p>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">期限</h4>
                                <p class="text-sm">
                                    @if($task->due_date)
                                        <span class="{{ $task->due_date < now()->toDateString() && in_array($task->status, ['pending', 'in_progress', 'review']) ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                            {{ $task->due_date->format('Y年m月d日') }}
                                            @if($task->due_date < now()->toDateString() && in_array($task->status, ['pending', 'in_progress', 'review']))
                                                <span class="ml-2 px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">期限切れ</span>
                                            @endif
                                        </span>
                                    @else
                                        <span class="text-gray-500">未設定</span>
                                    @endif
                                </p>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">作成日時</h4>
                                <p class="text-sm text-gray-900">{{ $task->created_at->format('Y年m月d日 H:i') }}</p>
                            </div>

                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-1">最終更新</h4>
                                <p class="text-sm text-gray-900">{{ $task->updated_at->format('Y年m月d日 H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- タスクの説明 -->
                    @if($task->description)
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">説明</h4>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-700 whitespace-pre-line">{{ $task->description }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- アクションボタン -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <div class="flex space-x-4">
                            <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                編集
                            </a>
                            
                            <button 
                                x-data="{}" 
                                @click="if(confirm('本当に削除しますか？')) { document.getElementById('delete-form').submit(); }"
                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                            >
                                削除
                            </button>
                            <form id="delete-form" action="{{ route('tasks.destroy', $task) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>

                        <!-- ステータス変更クイックアクション -->
                        @if($task->status !== 'completed')
                            <div class="flex space-x-2">
                                @if($task->status === 'pending')
                                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $task->title }}">
                                        <input type="hidden" name="description" value="{{ $task->description }}">
                                        <input type="hidden" name="priority" value="{{ $task->priority }}">
                                        <input type="hidden" name="due_date" value="{{ $task->due_date }}">
                                        <input type="hidden" name="team_id" value="{{ $task->team_id }}">
                                        <input type="hidden" name="assigned_to" value="{{ $task->assigned_to }}">
                                        <input type="hidden" name="status" value="in_progress">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">
                                            進行中にする
                                        </button>
                                    </form>
                                @elseif($task->status === 'in_progress')
                                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $task->title }}">
                                        <input type="hidden" name="description" value="{{ $task->description }}">
                                        <input type="hidden" name="priority" value="{{ $task->priority }}">
                                        <input type="hidden" name="due_date" value="{{ $task->due_date }}">
                                        <input type="hidden" name="team_id" value="{{ $task->team_id }}">
                                        <input type="hidden" name="assigned_to" value="{{ $task->assigned_to }}">
                                        <input type="hidden" name="status" value="review">
                                        <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-1 px-3 rounded text-sm">
                                            レビューにする
                                        </button>
                                    </form>
                                @elseif($task->status === 'review')
                                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $task->title }}">
                                        <input type="hidden" name="description" value="{{ $task->description }}">
                                        <input type="hidden" name="priority" value="{{ $task->priority }}">
                                        <input type="hidden" name="due_date" value="{{ $task->due_date }}">
                                        <input type="hidden" name="team_id" value="{{ $task->team_id }}">
                                        <input type="hidden" name="assigned_to" value="{{ $task->assigned_to }}">
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                                            完了にする
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>