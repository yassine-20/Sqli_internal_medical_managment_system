$(function () {
    let Calendar = FullCalendar.Calendar;
    var Draggable = FullCalendar.Draggable;

    let calendarEl = document.getElementById('calendar');
    var containerEl = document.getElementById('external-events');


    new Draggable(containerEl, {
        itemSelector: '.fc-event',
        eventData: function (eventEl) {
            return {
                title: eventEl.innerText
            };
        }
    });

    // Create calendar with config and handlers
    let calendarConfig = {
        ...CalendarConfig,
        eventReceive: EventHandlers.eventReceive,
        eventMouseEnter: EventHandlers.eventMouseEnter,
        eventResize: EventHandlers.eventResize,
        dateClick: EventHandlers.dateClick,
        eventDragStart: EventHandlers.eventDragStart,
        eventDragStop: EventHandlers.eventDragStop
    };

    window.calendar = new Calendar(calendarEl, calendarConfig);
    window.calendar.render();

    TrashZone.init();


    // Bind save button
    $('#saveTimeslots').on('click', function () {
        InvitationHandler.saveTimeslots();
    });
});