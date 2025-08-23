<x-mail::message>
# タスクのステータスが変更されました

こんにちは {{ $assignedTo->name }} さん、

{{ $changedBy->name }} さんによってタスクのステータスが変更されました。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
@if($task->due_date)
- **期限:** {{ $task->due_date->format('Y年m月d日') }}
@endif
- **優先度:** {{ $task->priority_label }}

**ステータス変更:**
- **変更前:** {{ $oldStatus }}
- **変更後:** {{ $newStatus }}

<x-mail::button :url="$url">
タスクを確認する
</x-mail::button>

よろしくお願いいたします。<br>
{{ config('app.name') }}
</x-mail::message>