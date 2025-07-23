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

    let calendar = new Calendar(calendarEl, {
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridDay'
        },
        editable: true,
        droppable: true,
        drop: function (info) {
            console.log({
                dragged: info.date
            })
        },
        eventResize: function (info) {
            console.log({
                dragged: info.event.end
            })
        },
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
        events: {
            url: 'http://localhost/api/event_resources',
            method: 'GET',
            extraParams: {
                custom_param1: 'something',
                custom_param2: 'somethingelse'
            },
            failure: function () {
                alert('there was an error while fetching events!');
            },
            color: 'yellow',
            textColor: 'black',
        },

        eventOverlap: false,
        dateClick: function(info) {
            if (calendar.view.type === 'dayGridMonth') {
                calendar.changeView('timeGridDay');
                calendar.gotoDate(info.date);
            }
        },
    });

    calendar.render();

    $('#populate-events').on('click', function () {
        const object = calendar.getEventById(1);

        console.log({
            events: calendar.getEvents(),
            eventObject: object,
            object: {
                start: object.start,
                end: object.end,
            }
        });
    });
});