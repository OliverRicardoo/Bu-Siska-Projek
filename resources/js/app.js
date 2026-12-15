import Chart from 'chart.js/auto';

window.Chart = Chart;

// Live image upload preview helper for studio dropzones
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-preview-input]').forEach((input) => {
        input.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const targetId = input.getAttribute('data-preview-input');
            const previewEl = document.getElementById(targetId);
            const nameEl = document.getElementById(`${targetId}-name`);
            if (!file || !previewEl) return;

            if (nameEl) {
                nameEl.textContent = file.name;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                previewEl.src = e.target.result;
                previewEl.classList.remove('hidden');
                const placeholder = document.getElementById(`${targetId}-placeholder`);
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    });
});
