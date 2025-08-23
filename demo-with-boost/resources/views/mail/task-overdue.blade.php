<x-mail::message>
# タスクが期限切れです

こんにちは {{ $assignedTo->name }} さん、

以下のタスクが期限切れとなっております。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
- **期限:** {{ $task->due_date->format('Y年m月d日') }}
- **優先度:** {{ $task->priority_label }}

@php
    $daysOverdue = now()->diffInDays($task->due_date);
@endphp

このタスクは **{{ $daysOverdue }}日** 期限を過ぎています。
できるだけ早急にタスクの完了をお願いいたします。

<x-mail::button :url="$url" color="error">
タスクを確認する
</x-mail::button>

よろしくお願いいたします。<br>
{{ config('app.name') }}
</x-mail::message>