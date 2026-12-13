// Admin panel behaviour: plain JS, no framework needed.

document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const toggle = document.getElementById('sidebar-toggle');
    const setSidebar = (open) => {
        sidebar?.classList.toggle('-translate-x-full', !open);
        backdrop?.classList.toggle('hidden', !open);
    };
    toggle?.addEventListener('click', () => setSidebar(true));
    backdrop?.addEventListener('click', () => setSidebar(false));

    // Confirm destructive actions: <form data-confirm="Are you sure?">
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    // Live image preview for file inputs
    document.querySelectorAll('input[data-image-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            const img = document.querySelector(`[data-preview-for="${input.id}"]`);
            const placeholder = document.querySelector(`[data-placeholder-for="${input.id}"]`);
            if (!file || !img) return;
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
            placeholder?.classList.add('hidden');
        });
    });

    // Character counters for inputs with maxlength
    document.querySelectorAll('[data-counter]').forEach((field) => {
        const counter = document.createElement('p');
        counter.className = 'mt-1 text-right text-xs text-slate-400';
        field.insertAdjacentElement('afterend', counter);
        const update = () => { counter.textContent = `${field.value.length} / ${field.maxLength}`; };
        field.addEventListener('input', update);
        update();
    });

    // Live text previews (SEO snippet)
    document.querySelectorAll('[data-preview-text]').forEach((target) => {
        const source = document.getElementById(target.dataset.previewText);
        source?.addEventListener('input', () => { target.textContent = source.value; });
    });

    // Repeater (homepage section items)
    document.querySelectorAll('[data-repeater]').forEach((repeater) => {
        const list = repeater.querySelector('[data-repeater-list]');
        const template = repeater.querySelector('template[data-repeater-template]');

        const reindex = () => {
            list.querySelectorAll('[data-repeater-item]').forEach((item, index) => {
                item.querySelectorAll('[name]').forEach((field) => {
                    field.name = field.name.replace(/items\[[^\]]*\]/, `items[${index}]`);
                });
            });
        };

        repeater.querySelector('[data-repeater-add]')?.addEventListener('click', () => {
            list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(Date.now())));
            reindex();
            list.lastElementChild?.querySelector('input')?.focus();
        });

        list.addEventListener('click', (event) => {
            const item = event.target.closest('[data-repeater-item]');
            if (!item) return;
            if (event.target.closest('[data-repeater-remove]')) item.remove();
            if (event.target.closest('[data-repeater-up]') && item.previousElementSibling) item.after(item.previousElementSibling);
            if (event.target.closest('[data-repeater-down]') && item.nextElementSibling) item.before(item.nextElementSibling);
            reindex();
        });
    });
});
