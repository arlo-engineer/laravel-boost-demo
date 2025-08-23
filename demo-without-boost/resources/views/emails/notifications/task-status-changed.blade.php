@component('mail::message')
# タスクのステータスが変更されました

{{ $user->name }}さん、

以下のタスクのステータスが変更されました。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
- **優先度:** {{ $task->priority_label }}
- **期限:** {{ $task->due_date ? $task->due_date->format('Y年m月d日') : '未設定' }}

**ステータス変更:**
- **変更前:** {{ $oldStatus }}
- **変更後:** {{ $newStatus }}

@component('mail::button', ['url' => $url])
タスクを確認する
@endcomponent

ステータスの変更についてご質問がございましたら、チームメンバーにお問い合わせください。

よろしくお願いします。<br>
{{ config('app.name') }}
@endcomponent