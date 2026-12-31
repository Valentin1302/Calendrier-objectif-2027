import 'bootstrap';
import { initCalendar } from './calendar';

document.getElementById('theme-toggle')?.addEventListener('click', () => {
    const root = document.documentElement;
    const theme = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';

    root.dataset.bsTheme = theme;
    localStorage.setItem('theme', theme);
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// Show a field only for the selected space or status.
['space', 'status'].forEach((name) => {
    const select = document.getElementById(name);
    const targets = document.querySelectorAll(`[data-show-when-${name}]`);
    const refresh = () =>
        targets.forEach((target) => {
            target.hidden = target.getAttribute(`data-show-when-${name}`) !== select.value;
        });

    if (select) {
        select.addEventListener('change', refresh);
        refresh();
    }
});

const calendarElement = document.getElementById('calendar');

if (calendarElement) {
    initCalendar(calendarElement);
}
