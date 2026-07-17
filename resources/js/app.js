// نقطة دخول الجافاسكريبت — Vite بيجمعها
import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// إرسال فورم التعديل عند الضغط على Enter داخل حقل التعديل
document.addEventListener('DOMContentLoaded', () => {
    // إغلاق وضع التعديل بزر Escape
    document.querySelectorAll('[data-edit-input]').forEach((input) => {
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const view = input.closest('li')?.querySelector('[data-view]');
                const edit = input.closest('li')?.querySelector('[data-edit]');
                if (view && edit) {
                    edit.classList.add('hidden');
                    view.classList.remove('hidden');
                }
            }
        });
    });
});
