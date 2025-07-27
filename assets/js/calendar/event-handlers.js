// event-handlers.js - All calendar event handlers
const EventHandlers = {
    eventReceive: function(info) {
        var event = info.event;

        // Get input values
        var collaboratorText = $('#invitation_collaborator option:selected').text();
        var doctorText = $('#invitation_doctor option:selected').text();
        var collaboratorVal = $('#invitation_collaborator').val();
        var doctorVal = $('#invitation_doctor').val();

        // Validate inputs
        if (!collaboratorVal || !doctorVal) {
            Swal.close();
            Swal.fire('Erreur', 'Veuillez sélectionner un Collaborateur et Médecin.', 'error');
            event.remove();
            return;
        }

        var originalTitle = event.title;
        event.setProp('title', `${originalTitle} - ${collaboratorText} avec Dr. ${doctorText}`);

        // Fix bug of end time doesn't get selected by default when dragging the event
        if (!event.end) {
            let newEnd = new Date(event.start.getTime() + (60 * 60 * 1000));
            event.setEnd(newEnd);
        }

        event.setExtendedProp('collaborator', collaboratorVal);
        event.setExtendedProp('doctor', doctorVal);
        event.setExtendedProp('visiteType', originalTitle);
        event.setExtendedProp('isValid', true);
    },

    // set all events from EventProvider to not allowed
    eventMouseEnter: function(info) {
        if (info.event.extendedProps.isValid === false ||
            info.event.extendedProps.isValid === undefined) {
            info.el.style.cursor = 'not-allowed';
        }
    },

    eventResize: function(info) {
        console.log({
            dragged: info.event.end
        });
    },

    dateClick: function(info) {
        if (window.calendar.view.type === 'dayGridMonth') {
            window.calendar.changeView('timeGridDay');
            window.calendar.gotoDate(info.date);
        }
    },

    eventDragStart: function(info) {
        const trashZone = document.getElementById('trash-zone');
        if (trashZone) {
            trashZone.style.display = 'flex';
            trashZone.classList.add('drag-active');
        }
    },

    eventDragStop: function(info) {
        const mouseX = info.jsEvent.clientX;
        const mouseY = info.jsEvent.clientY;

        const elementUnderCursor = document.elementFromPoint(mouseX, mouseY);
        console.log('Element under cursor:', elementUnderCursor);

        if (elementUnderCursor &&
            (elementUnderCursor.className === 'main-footer' ||
                elementUnderCursor.closest('#trash-zone'))) {

            if (confirm('Supprimer cet événement du calendrier ?')) {
                info.event.remove();
            } else {
                info.revert();
            }
        }
    }


};