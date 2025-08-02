import { CalendarConfig } from './js/calendar/calendar-config.js';

$(function () {
    let calendarConfig = {
        ...CalendarConfig,
        initialView: 'timeGridWeek',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        dateClick: function(info) {
            if (info.view.type === 'dayGridMonth') {
                this.changeView('timeGridDay');
                this.gotoDate(info.date);
            }
        },
        locale: 'fr',
        events: function(fetchInfo, successCallback, failureCallback) {
            const baseParams = $('form[name=appointment_filter]').serialize();
            const extraParams = $.param({
                start: fetchInfo.startStr,
                end: fetchInfo.endStr,
                customFilter: 'active'
            });

            const fullParams = `${baseParams}&${extraParams}`;

            $.ajax({
                // @TODO use FOSJSRouting instead
                url: 'http://localhost/api/v2/calendar/events',
                method: 'GET',
                data: fullParams,
                success: successCallback,
                error: failureCallback
            });
        },
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            const props = info.event.extendedProps;
            $('#modal-collaborator-name').text(props.collaboratorName);
            $('#modal-doctor-name').text(props.doctorName);
            $('#modal-visit-type').text(props.visitType);
            $('#modal-datetime').text(moment(info.event.start).format('DD/MM/YYYY à HH:mm'));
            $('#appointmentModal').modal('show');
        }
    };

    let calendarElement = document.getElementById('calendar');

    let Calendar = FullCalendar.Calendar;

    let calendarObject = new Calendar(calendarElement, calendarConfig);

    calendarObject.render();

    $('#filter-collaborator, #filter-doctor, #filter-type').on('input change', function () {
        calendar.refetchEvents();
    });

    $('form[name=appointment_filter]').on('submit', function (e) {
        e.preventDefault();
        calendarObject.refetchEvents();
    })
});
