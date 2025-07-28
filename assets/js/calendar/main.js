$(function () {
    let Calendar = FullCalendar.Calendar;
    var Draggable = FullCalendar.Draggable;

    let calendarEl = document.getElementById('calendar');
    var containerEl = document.getElementById('external-events');


    // new Draggable(containerEl, {
    //     itemSelector: '.fc-event',
    //     eventData: function (eventEl) {
    //         return {
    //             title: eventEl.innerText
    //         };
    //     }
    // });

    // Create calendar with config and handlers
    let calendarConfig = {
        ...CalendarConfig,
        eventReceive: EventHandlers.eventReceive,
        eventMouseEnter: EventHandlers.eventMouseEnter,
        eventMouseLeave: EventHandlers.eventMouseLeave,
        eventResize: EventHandlers.eventResize,
        dateClick: EventHandlers.dateClick,
    };

    // Apply colors to external events
    const events = containerEl.querySelectorAll('.fc-event');
    events.forEach(event => {
        const color = event.dataset.color;
        if (color) {
            event.style.backgroundColor = color;
            event.style.borderColor = color;
            event.style.color = 'white';
        }
    });

    // Make them draggable with color data (KEEP ONLY THIS ONE)
    new Draggable(containerEl, {
        itemSelector: '.fc-event',
        eventData: function (eventEl) {
            const title = eventEl.querySelector('.fc-event-main').textContent;
            const color = eventEl.dataset.color;

            return {
                title: title,
                backgroundColor: color,
                borderColor: color,
                textColor: 'white'
            };
        }
    });

    window.calendar = new Calendar(calendarEl, calendarConfig);
    window.calendar.render();


    // Bind save button
    $('#saveTimeslots').on('click', function () {
        InvitationHandler.saveTimeslots();
    });
});