<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('tasks.index') }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $task->title }}
                </h2>
            </div>
            
            @if($task->status !== 'completed')
                <div class="flex items-center gap-3">
                    <a href="{{ route('tasks.edit', $task) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
                        編集
                    </a>
                    <button x-data @click="$dispatch('confirm-delete')" 
                            class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
                        削除
                    </button>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- タスク情報 -->
                    <div class="mb-8">
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex-1">
                                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $task->title }}</h1>
                                @if($task->description)
                                    <p class="text-gray-600 leading-relaxed">{{ $task->description }}</p>
                                @endif
                            </div>
                            
                            <div class="flex flex-col items-end gap-2 ml-6">
                                <x-status-badge :status="$task->status" class="text-sm" />
                                <x-priority-indicator :priority="$task->priority" />
                            </div>
                        </div>

                        <!-- タスク詳細 -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 rounded-lg p-4">
                            <div class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">チーム</dt>
                                    <dd class="text-sm text-gray-900 font-medium">{{ $task->team->name }}</dd>
                                </div>
                                
                                @if($task->assignedTo)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">担当者</dt>
                                        <dd class="text-sm text-gray-900 font-medium">{{ $task->assignedTo->name }}</dd>
                                    </div>
                                @endif

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">作成者</dt>
                                    <dd class="text-sm text-gray-900 font-medium">{{ $task->createdBy->name }}</dd>
                                </div>
                            </div>

                            <div class="space-y-3">
                                @if($task->due_date)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">期限</dt>
                                        <dd class="text-sm font-medium {{ $task->due_date < now() && $task->status !== 'completed' ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ $task->due_date->format('Y年n月j日') }}
                                            @if($task->due_date < now() && $task->status !== 'completed')
                                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded ml-2">期限切れ</span>
                                            @endif
                                        </dd>
                                    </div>
                                @endif

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">作成日時</dt>
                                    <dd class="text-sm text-gray-900">{{ $task->created_at->format('Y年n月j日 H:i') }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">最終更新</dt>
                                    <dd class="text-sm text-gray-900">{{ $task->updated_at->format('Y年n月j日 H:i') }}</dd>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 削除確認モーダル -->
    <div x-data="{ showModal: false }" 
         @confirm-delete.window="showModal = true"
         x-show="showModal" 
         x-transition.opacity.duration.300ms
         class="fixed inset-0 bg-gray-500 bg-opacity-50 flex items-center justify-center z-50"
         style="display: none;">
        
        <div x-show="showModal" 
             x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 transform scale-95" 
             x-transition:enter-end="opacity-100 transform scale-100" 
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 transform scale-100" 
             x-transition:leave-end="opacity-0 transform scale-95"
             class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            
            <h3 class="text-lg font-medium text-gray-900 mb-4">タスクを削除しますか？</h3>
            <p class="text-sm text-gray-600 mb-6">この操作は取り消すことができません。</p>
            
            <div class="flex justify-end gap-3">
                <button @click="showModal = false" 
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md text-sm transition-colors">
                    キャンセル
                </button>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
                        削除
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>