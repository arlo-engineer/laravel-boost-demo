<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('通知') }}
            </h2>
            <div class="flex space-x-2">
                <button id="mark-all-read" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    すべて既読にする
                </button>
                <a href="{{ route('notifications.settings') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    通知設定
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($notifications->count() > 0)
                        <div class="space-y-4">
                            @foreach($notifications as $notification)
                                <div class="border rounded-lg p-4 {{ $notification->read_at ? 'bg-gray-50' : 'bg-blue-50 border-blue-200' }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2">
                                                <h3 class="font-medium text-gray-900">
                                                    @switch($notification->data['type'] ?? '')
                                                        @case('task_assigned')
                                                            タスクが割り当てられました
                                                            @break
                                                        @case('task_due_tomorrow')
                                                            タスクの期限が明日です
                                                            @break
                                                        @case('task_overdue')
                                                            タスクの期限が過ぎています
                                                            @break
                                                        @case('task_status_changed')
                                                            タスクのステータスが変更されました
                                                            @break
                                                        @default
                                                            通知
                                                    @endswitch
                                                </h3>
                                                @if(!$notification->read_at)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        未読
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <p class="text-gray-600 mt-1">
                                                <strong>{{ $notification->data['task_title'] ?? '' }}</strong>
                                                @if(isset($notification->data['assigned_by']))
                                                    - {{ $notification->data['assigned_by'] }}より
                                                @endif
                                            </p>
                                            
                                            @if(isset($notification->data['old_status_label']) && isset($notification->data['new_status_label']))
                                                <p class="text-sm text-gray-500 mt-1">
                                                    ステータス: {{ $notification->data['old_status_label'] }} → {{ $notification->data['new_status_label'] }}
                                                </p>
                                            @endif
                                            
                                            <p class="text-sm text-gray-500 mt-2">
                                                {{ $notification->created_at->format('Y年m月d日 H:i') }}
                                            </p>
                                        </div>
                                        
                                        <div class="flex items-center space-x-2">
                                            @if(isset($notification->data['url']))
                                                <a href="{{ $notification->data['url'] }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                                    詳細を見る
                                                </a>
                                            @endif
                                            
                                            @if(!$notification->read_at)
                                                <button 
                                                    class="mark-as-read text-gray-500 hover:text-gray-700 text-sm ml-2"
                                                    data-notification-id="{{ $notification->id }}"
                                                >
                                                    既読にする
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-6">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-gray-500">
                                <p class="text-lg">通知はありません</p>
                                <p class="text-sm mt-2">新しい通知があるとここに表示されます。</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('mark-all-read').addEventListener('click', function() {
            fetch('{{ route('notifications.read-all') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });

        document.querySelectorAll('.mark-as-read').forEach(button => {
            button.addEventListener('click', function() {
                const notificationId = this.dataset.notificationId;
                
                fetch(`/notifications/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            });
        });
    </script>
</x-app-layout>