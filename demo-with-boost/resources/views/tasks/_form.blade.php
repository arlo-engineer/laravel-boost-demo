@props(['task' => null, 'teams', 'teamMembers'])

<div class="space-y-6">
    <!-- タイトル -->
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
            タイトル <span class="text-red-500">*</span>
        </label>
        <input type="text" name="title" id="title" 
               value="{{ old('title', $task?->title) }}"
               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror"
               required maxlength="255">
        @error('title')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- 説明 -->
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">説明</label>
        <textarea name="description" id="description" rows="4"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror"
                  maxlength="1000">{{ old('description', $task?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- ステータス -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                ステータス <span class="text-red-500">*</span>
            </label>
            <select name="status" id="status" 
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('status') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror" 
                    required>
                <option value="">選択してください</option>
                <option value="pending" {{ old('status', $task?->status) === 'pending' ? 'selected' : '' }}>保留中</option>
                <option value="in_progress" {{ old('status', $task?->status) === 'in_progress' ? 'selected' : '' }}>進行中</option>
                <option value="review" {{ old('status', $task?->status) === 'review' ? 'selected' : '' }}>レビュー中</option>
                <option value="completed" {{ old('status', $task?->status) === 'completed' ? 'selected' : '' }}>完了</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- 優先度 -->
        <div>
            <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">
                優先度 <span class="text-red-500">*</span>
            </label>
            <select name="priority" id="priority" 
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('priority') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror" 
                    required>
                <option value="">選択してください</option>
                <option value="low" {{ old('priority', $task?->priority) === 'low' ? 'selected' : '' }}>低</option>
                <option value="medium" {{ old('priority', $task?->priority) === 'medium' ? 'selected' : '' }}>中</option>
                <option value="high" {{ old('priority', $task?->priority) === 'high' ? 'selected' : '' }}>高</option>
                <option value="urgent" {{ old('priority', $task?->priority) === 'urgent' ? 'selected' : '' }}>緊急</option>
            </select>
            @error('priority')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 期限 -->
        <div>
            <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">
                期限 <span class="text-red-500">*</span>
            </label>
            <input type="date" name="due_date" id="due_date" 
                   value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}"
                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('due_date') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror"
                   required min="{{ date('Y-m-d') }}">
            @error('due_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- チーム -->
        <div>
            <label for="team_id" class="block text-sm font-medium text-gray-700 mb-1">
                チーム <span class="text-red-500">*</span>
            </label>
            <select name="team_id" id="team_id" 
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('team_id') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror" 
                    required>
                <option value="">選択してください</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}" {{ old('team_id', $task?->team_id) == $team->id ? 'selected' : '' }}>
                        {{ $team->name }}
                    </option>
                @endforeach
            </select>
            @error('team_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- 担当者 -->
    <div>
        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-1">担当者</label>
        <select name="assigned_to" id="assigned_to" 
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('assigned_to') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
            <option value="">未割り当て</option>
            @foreach($teamMembers as $member)
                <option value="{{ $member->id }}" {{ old('assigned_to', $task?->assigned_to) == $member->id ? 'selected' : '' }}>
                    {{ $member->name }}
                </option>
            @endforeach
        </select>
        @error('assigned_to')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>