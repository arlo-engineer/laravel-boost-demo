<x-mail::message>
# 新しいタスクが割り当てられました

こんにちは {{ $assignedTo->name }} さん、

{{ $assignedBy->name }} さんから新しいタスクが割り当てられました。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
@if($task->due_date)
- **期限:** {{ $task->due_date->format('Y年m月d日') }}
@endif
- **優先度:** {{ $task->priority_label }}

<x-mail::button :url="$url">
タスクを確認する
</x-mail::button>

よろしくお願いいたします。<br>
{{ config('app.name') }}
</x-mail::message>