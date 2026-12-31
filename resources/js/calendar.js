import { Calendar } from '@fullcalendar/core';
import frLocale from '@fullcalendar/core/locales/fr';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';
import timeGridPlugin from '@fullcalendar/timegrid';

const BUSY_DAY_THRESHOLD = 3;

export function initCalendar(element) {
    const { events, dayUrl, today } = element.dataset;
    const isSmallScreen = window.matchMedia('(max-width: 576px)').matches;

    // Outside 2027, the calendar opens on January 2027.
    const initialDate = today.startsWith('2027') ? today : '2027-01-01';

    const markBusyDays = () => {
        const counts = {};

        calendar.getEvents()
            .filter((event) => event.extendedProps.type === 'activity')
            .forEach((event) => {
                const day = event.startStr.slice(0, 10);
                counts[day] = (counts[day] ?? 0) + 1;
            });

        element.querySelectorAll('[data-date]').forEach((cell) => {
            cell.classList.toggle('is-busy', (counts[cell.dataset.date] ?? 0) >= BUSY_DAY_THRESHOLD);
        });
    };

    const calendar = new Calendar(element, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
        locale: frLocale,
        initialView: 'dayGridMonth',
        initialDate,
        validRange: { start: '2027-01-01', end: '2028-01-01' },
        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay',
        },
        height: 'auto',
        firstDay: 1,
        slotMinTime: '07:00:00',
        slotMaxTime: '22:00:00',
        dayMaxEvents: isSmallScreen ? 2 : 5,
        eventOrder: '-allDay,start,title',
        displayEventEnd: true,
        events,
        eventsSet: markBusyDays,
        datesSet: () => requestAnimationFrame(markBusyDays),
        dateClick: ({ dateStr }) => window.location.assign(`${dayUrl}/${dateStr.slice(0, 10)}`),
    });

    calendar.render();
}
