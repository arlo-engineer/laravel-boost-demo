@props(['task' => null, 'teams', 'teamMembers'])

<div class="space-y-6" x-data="taskForm()">
    <!-- タイトル -->
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
            タイトル <span class="text-red-500">*</span>
        </label>
        <input 
            type="text" 
            id="title" 
            name="title" 
            value="{{ old('title', $task?->title) }}" 
            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('title') border-red-300 @enderror"
            required
        >
        @error('title')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- 説明 -->
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
            説明
        </label>
        <textarea 
            id="description" 
            name="description" 
            rows="4" 
            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('description') border-red-300 @enderror"
        >{{ old('description', $task?->description) }}</textarea>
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
            <select 
                id="status" 
                name="status" 
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('status') border-red-300 @enderror"
                required
            >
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
            <select 
                id="priority" 
                name="priority" 
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('priority') border-red-300 @enderror"
                required
            >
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
        <!-- チーム -->
        <div>
            <label for="team_id" class="block text-sm font-medium text-gray-700 mb-1">
                チーム <span class="text-red-500">*</span>
            </label>
            <select 
                id="team_id" 
                name="team_id" 
                x-model="selectedTeam"
                @change="updateTeamMembers()"
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('team_id') border-red-300 @enderror"
                required
            >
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

        <!-- 担当者 -->
        <div>
            <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-1">
                担当者
            </label>
            <select 
                id="assigned_to" 
                name="assigned_to" 
                x-show="selectedTeam"
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('assigned_to') border-red-300 @enderror"
            >
                <option value="">未割当</option>
                <template x-for="member in availableMembers" :key="member.id">
                    <option 
                        :value="member.id" 
                        :selected="member.id == '{{ old('assigned_to', $task?->assigned_to) }}'"
                        x-text="member.name"
                    ></option>
                </template>
            </select>
            @error('assigned_to')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- 期限 -->
    <div>
        <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">
            期限
        </label>
        <input 
            type="date" 
            id="due_date" 
            name="due_date" 
            value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}" 
            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('due_date') border-red-300 @enderror"
        >
        @error('due_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<script>
function taskForm() {
    return {
        selectedTeam: '{{ old('team_id', $task?->team_id) }}',
        availableMembers: @json($teamMembers),
        
        updateTeamMembers() {
            if (this.selectedTeam) {
                fetch(`/teams/${this.selectedTeam}/members`)
                    .then(response => response.json())
                    .then(data => {
                        this.availableMembers = data;
                    })
                    .catch(error => {
                        console.error('Error fetching team members:', error);
                        this.availableMembers = [];
                    });
            } else {
                this.availableMembers = [];
            }
        }
    }
}
</script>