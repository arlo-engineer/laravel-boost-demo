<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                タスク管理
            </h2>
            <a href="{{ route('tasks.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
                新規タスク作成
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- フラッシュメッセージ -->
            @if(session('success'))
                <div class="mb-6">
                    <x-alert type="success">{{ session('success') }}</x-alert>
                </div>
            @endif
            
            @if(session('error'))
                <div class="mb-6">
                    <x-alert type="error">{{ session('error') }}</x-alert>
                </div>
            @endif

            <!-- フィルタ -->
            @include('tasks._filters', ['teamMembers' => $teamMembers])

            <!-- タスク一覧 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if($tasks->count() > 0)
                    <div class="p-6">
                        <div class="mb-4 flex items-center justify-between">
                            <p class="text-sm text-gray-700">
                                {{ $tasks->total() }}件中 {{ $tasks->firstItem() }}-{{ $tasks->lastItem() }}件を表示
                            </p>
                        </div>

                        <div class="grid gap-4">
                            @foreach($tasks as $task)
                                <x-task-card :task="$task" />
                            @endforeach
                        </div>

                        <!-- ページネーション -->
                        @if($tasks->hasPages())
                            <div class="mt-6 border-t border-gray-200 pt-6">
                                {{ $tasks->links() }}
                            </div>
                        @endif
                    </div>
                @else
                    <div class="p-6 text-center">
                        <div class="max-w-md mx-auto">
                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-gray-100 mb-4">
                                <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">タスクがありません</h3>
                            <p class="text-gray-500 mb-4">新しいタスクを作成して始めましょう。</p>
                            <a href="{{ route('tasks.create') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md text-sm transition-colors">
                                新規タスク作成
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>