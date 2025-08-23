<x-mail::message>
# タスクの期限が明日です

こんにちは {{ $assignedTo->name }} さん、

以下のタスクの期限が明日となっております。

**タスク詳細:**
- **タイトル:** {{ $task->title }}
- **説明:** {{ $task->description }}
- **期限:** {{ $task->due_date->format('Y年m月d日') }}
- **優先度:** {{ $task->priority_label }}

お早めにタスクの完了をお願いいたします。

<x-mail::button :url="$url">
タスクを確認する
</x-mail::button>

よろしくお願いいたします。<br>
{{ config('app.name') }}
</x-mail::message>