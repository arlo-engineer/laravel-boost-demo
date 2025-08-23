@component('mail::message')
# タスクの期限が過ぎています

{{ $user->name }}さん、

以下のタスクの期限が過ぎています。至急対応をお願いいたします。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
- **優先度:** {{ $task->priority_label }}
- **期限:** {{ $task->due_date->format('Y年m月d日') }}（{{ now()->diffInDays($task->due_date) }}日経過）
- **現在のステータス:** {{ $task->status_label }}

@component('mail::button', ['url' => $url])
タスクを確認する
@endcomponent

期限切れのタスクです。至急完了または更新をお願いいたします。

よろしくお願いします。<br>
{{ config('app.name') }}
@endcomponent