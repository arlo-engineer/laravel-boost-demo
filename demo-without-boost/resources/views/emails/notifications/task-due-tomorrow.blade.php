@component('mail::message')
# タスクの期限が明日です

{{ $user->name }}さん、

以下のタスクの期限が明日（{{ $task->due_date->format('Y年m月d日') }}）です。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
- **優先度:** {{ $task->priority_label }}
- **現在のステータス:** {{ $task->status_label }}

@component('mail::button', ['url' => $url])
タスクを確認する
@endcomponent

期限に間に合うよう、タスクの完了をお願いいたします。

よろしくお願いします。<br>
{{ config('app.name') }}
@endcomponent