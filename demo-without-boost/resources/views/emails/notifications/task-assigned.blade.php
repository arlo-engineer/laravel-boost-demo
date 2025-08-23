@component('mail::message')
# 新しいタスクが割り当てられました

{{ $user->name }}さん、

新しいタスクが割り当てられました。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
- **優先度:** {{ $task->priority_label }}
- **期限:** {{ $task->due_date ? $task->due_date->format('Y年m月d日') : '未設定' }}
- **作成者:** {{ $task->createdBy->name }}

@component('mail::button', ['url' => $url])
タスクを確認する
@endcomponent

このタスクについて質問がある場合は、作成者にお問い合わせください。

よろしくお願いします。<br>
{{ config('app.name') }}
@endcomponent