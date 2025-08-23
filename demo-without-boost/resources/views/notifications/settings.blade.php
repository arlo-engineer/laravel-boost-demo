<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('通知設定') }}
            </h2>
            <a href="{{ route('notifications.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                通知一覧に戻る
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="post" action="{{ route('notifications.settings.update') }}">
                        @csrf
                        @method('patch')

                        <div class="space-y-6">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">メール通知設定</h3>
                                <div class="space-y-4">
                                    <div class="flex items-center">
                                        <input 
                                            id="email_task_assigned" 
                                            name="email_task_assigned" 
                                            type="checkbox" 
                                            value="1"
                                            {{ $settings->email_task_assigned ? 'checked' : '' }}
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                        >
                                        <label for="email_task_assigned" class="ml-2 block text-sm text-gray-900">
                                            タスクが割り当てられた時
                                        </label>
                                    </div>

                                    <div class="flex items-center">
                                        <input 
                                            id="email_task_due_reminder" 
                                            name="email_task_due_reminder" 
                                            type="checkbox" 
                                            value="1"
                                            {{ $settings->email_task_due_reminder ? 'checked' : '' }}
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                        >
                                        <label for="email_task_due_reminder" class="ml-2 block text-sm text-gray-900">
                                            タスクの期限が近づいた時
                                        </label>
                                    </div>

                                    <div class="flex items-center">
                                        <input 
                                            id="email_task_overdue" 
                                            name="email_task_overdue" 
                                            type="checkbox" 
                                            value="1"
                                            {{ $settings->email_task_overdue ? 'checked' : '' }}
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                        >
                                        <label for="email_task_overdue" class="ml-2 block text-sm text-gray-900">
                                            タスクの期限が過ぎた時
                                        </label>
                                    </div>

                                    <div class="flex items-center">
                                        <input 
                                            id="email_task_status_changed" 
                                            name="email_task_status_changed" 
                                            type="checkbox" 
                                            value="1"
                                            {{ $settings->email_task_status_changed ? 'checked' : '' }}
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                        >
                                        <label for="email_task_status_changed" class="ml-2 block text-sm text-gray-900">
                                            タスクのステータスが変更された時
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">アプリ内通知設定</h3>
                                <div class="flex items-center">
                                    <input 
                                        id="database_notifications" 
                                        name="database_notifications" 
                                        type="checkbox" 
                                        value="1"
                                        {{ $settings->database_notifications ? 'checked' : '' }}
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                    >
                                    <label for="database_notifications" class="ml-2 block text-sm text-gray-900">
                                        アプリ内通知を受け取る
                                    </label>
                                </div>
                                <p class="text-sm text-gray-500 mt-2">
                                    アプリ内の通知センターに通知を表示します。
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-6">
                            <x-primary-button>{{ __('設定を保存') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>