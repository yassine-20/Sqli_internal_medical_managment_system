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

        eventReceive: function(info) {
            var event = info.event;

            // Get input values
            var collaboratorText = $('#invitation_collaborator option:selected').text();
            var doctorText = $('#invitation_doctor option:selected').text();

            var collaboratorVal = $('#invitation_collaborator').val()
            var doctorVal = $('#invitation_doctor').val();

            // Validate inputs
            if (!collaboratorVal || !doctorVal) {
                alert('Please select both Collaborator and Doctor.');
                event.remove();
                return;
            }

            var originalTitle = event.title;
            event.setProp('title', `${originalTitle} - ${collaboratorText} with Dr. ${doctorText}`);

            event.setExtendedProp('collaborator', collaboratorVal);
            event.setExtendedProp('doctor', doctorVal);
            event.setExtendedProp('visiteType', originalTitle);
            event.setExtendedProp('isValid', true);
        },

        // drop: function (info) {
        //     var collaborator = $('#invitation_collaborator').val();
        //     var doctor = $('#invitation_doctor').val();
        //
        //     if (!collaborator || !doctor) {
        //         alert('Please select both Collaborator and Doctor.');
        //         info.revert();  // cancel the drop
        //         return;
        //     }
        //
        //     var autoEvent = calendar.getEvents().find(e => e.startStr === info.dateStr);
        //     if (autoEvent) {
        //         autoEvent.remove();
        //     }
        //
        //     // Get dragable title
        //     var originalTitle = $(info.draggedEl).find('.fc-event-main').text().trim();
        //
        //     // new title
        //     calendar.addEvent({
        //         title: originalTitle + ' - ' + collaborator + ' with ' + doctor,
        //         start: info.date,
        //         allDay: info.allDay,
        //         extendedProps: {
        //             collaborator: collaborator,
        //             doctor: doctor
        //         }
        //     });
        // },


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

    $('#saveTimeslots').on('click', function () {
        let events = calendar.getEvents();
        let scheduledData = [];

        var collaboratorVal = $('#invitation_collaborator').val()
        var doctorVal = $('#invitation_doctor').val();

        // Validate inputs
        if (!collaboratorVal || !doctorVal) {
            alert('Please select both Collaborator and Doctor.');
            return;
        }

        events.forEach(function (event) {
            if (event.extendedProps.isValid === true){
                scheduledData.push({
                    date: event.start.toISOString(),
                    timeslotType: event.extendedProps.visiteType,
                    collaborator: event.extendedProps.collaborator,
                    doctor: event.extendedProps.doctor
                });
            }
        });

        if (scheduledData.length === 0) {
            alert('No new timeslots to save.');
            return;
        }

        // TODO : After successful save in backend → mark events as saved (false)
        // events.forEach(function (event) {
        //     if (event.extendedProps.isValid === true) {
        //         event.setExtendedProp('isTimeslot', false);
        //     }
        // });
        //
        // $('#invitation_collaborator').val('').trigger('change');
        // $('#invitation_doctor').val('').trigger('change');

        console.log(scheduledData);

        SendTimeSlotsToBackend(scheduledData , events);
    });

    function SendTimeSlotsToBackend(scheduledData , events){
        $.ajax({
            url: '/save-timeslots',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ timeslots: scheduledData }),
            success: function(response) {

                $('#invitation_collaborator').val('').trigger('change');
                $('#invitation_doctor').val('').trigger('change');
                events.forEach(function (event) {
                    if (event.extendedProps.isValid === true) {
                        event.setExtendedProp('isTimeslot', false);
                    }
                });

            },
            error: function() {
                alert('Error while saving');
            }
        });
    }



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