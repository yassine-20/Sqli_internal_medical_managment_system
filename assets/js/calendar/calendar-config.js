// calendar-config.js - Calendar settings and configuration
const CalendarConfig = {
    timeZone: 'local',
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridDay'
    },
    editable: true,
    droppable: true,
    initialView: 'timeGridDay',
    initialDate: new Date(),
    locale: 'fr',
    firstDay: 1,
    themeSystem: 'bootstrap',
    slotMinTime: '07:00:00',
    slotMaxTime: '19:00:00',
    slotDuration: '00:15:00',
    businessHours: {
        daysOfWeek: [1, 2, 3, 4, 5],
        startTime: '08:00',
        endTime: '18:00',
    },
    hiddenDays: [0, 6],
    height: 'auto',
    allDaySlot: false,
    eventOverlap: false,
    events: {
        url: 'http://localhost/api/event_resources',
        method: 'GET',
        success: function(data) {
            console.log('Events fetched:', data);
        },
        failure: function () {
            Swal.close();
            Swal.fire('Erreur', 'Il y a eu une erreur lors du chargement des créneaux!', 'error');
        },
    },
};