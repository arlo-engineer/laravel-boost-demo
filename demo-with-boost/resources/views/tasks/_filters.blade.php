<form method="GET" action="{{ route('tasks.index') }}" class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6" x-data="{ expanded: false }">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-medium text-gray-900">フィルタ</h3>
        <button type="button" @click="expanded = !expanded" class="text-sm text-blue-600 hover:text-blue-700">
            <span x-text="expanded ? '閉じる' : '詳細フィルタ'"></span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- ステータス -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">ステータス</label>
            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" @change="$el.form.submit()">
                <option value="">すべて</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>保留中</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>進行中</option>
                <option value="review" {{ request('status') === 'review' ? 'selected' : '' }}>レビュー中</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>完了</option>
            </select>
        </div>

        <!-- 優先度 -->
        <div>
            <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">優先度</label>
            <select name="priority" id="priority" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" @change="$el.form.submit()">
                <option value="">すべて</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>低</option>
                <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>中</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>高</option>
                <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>緊急</option>
            </select>
        </div>

        <!-- 担当者 -->
        <div>
            <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-1">担当者</label>
            <select name="assigned_to" id="assigned_to" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" @change="$el.form.submit()">
                <option value="">すべて</option>
                @foreach($teamMembers as $member)
                    <option value="{{ $member->id }}" {{ request('assigned_to') == $member->id ? 'selected' : '' }}>
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- アクション -->
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
                フィルタ
            </button>
            <a href="{{ route('tasks.index') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md text-sm text-center transition-colors">
                リセット
            </a>
        </div>
    </div>
</form>