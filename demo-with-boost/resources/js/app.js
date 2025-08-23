import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// タスク管理用のAlpine.jsコンポーネント
Alpine.data('taskFilters', () => ({
    autoSubmit: false,

    init() {
        // フィルタの自動送信を有効にする
        this.autoSubmit = true;
    },

    submitForm() {
        if (this.autoSubmit) {
            this.$el.closest('form').submit();
        }
    }
}));

Alpine.start();
