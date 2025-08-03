// event-handlers.js - All calendar event handlers
export const EventHandlers = {
    eventReceive: function(info) {
        // =========================
        var event = info.event;

        // Get input values
        var collaboratorText = $('#invitation_collaborator option:selected').text();
        var doctorText = $('#invitation_doctor option:selected').text();
        var collaboratorVal = $('#invitation_collaborator').val();
        var doctorVal = $('#invitation_doctor').val();

        // Validate inputs
        if (!collaboratorVal || !doctorVal) {
            Swal.close();
            Swal.fire({
                title: 'Erreur',
                text: 'Veuillez sélectionner un Collaborateur et Médecin.',
                icon: 'error',
                confirmButtonColor: '#007BFF'
            });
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

    eventMouseEnter: function(info) {
        // apply not allowed cursor on saved events
        if (info.event.extendedProps.isValid === false ||
            info.event.extendedProps.isValid === undefined) {
            info.el.style.cursor = 'not-allowed';
        }

        // ========== Delete event logic ===========
        const isFromBackend = info.event.extendedProps.isFromBackend;

        if(isFromBackend === undefined){  // TODO: => NOTE: this apply delete logic on events that are not coming from backend !!!!
            // Create delete button
            const deleteButton = document.createElement('span');
            deleteButton.innerHTML = '×';
            deleteButton.className = 'event-delete-btn';
            deleteButton.id = 'delete_btn'
            deleteButton.style.cssText = `
                position: absolute;
                top: -5px;
                right: -5px;
                width: 18px;
                height: 18px;
                background: #ff4757;
                color: white;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                font-size: 12px;
                font-weight: bold;
                line-height: 1;
                z-index: 10;
                opacity: 0;
                transition: opacity 0.2s ease;
            `;

            if (getComputedStyle(info.el).position === 'static') {
                info.el.style.position = 'relative';
            }

            // delete hover effect
            info.el.addEventListener('mouseenter', function() {
                deleteButton.style.opacity = '1';
            });

            info.el.addEventListener('mouseleave', function() {
                deleteButton.style.opacity = '0';
            });

            // Handle delete click
            deleteButton.addEventListener('click', function(e) {
                e.stopPropagation();

                Swal.close();

                Swal.fire({
                    text: 'Supprimer cet événement du calendrier ?',
                    showCancelButton: true,
                    confirmButtonColor: '#007BFF',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        info.event.remove();
                    }
                });
            });

            // Append delete button to event element
            info.el.appendChild(deleteButton);
        }


    },
    eventMouseLeave: function() {
        const deleteBtn = document.getElementById('delete_btn')
        deleteBtn?.remove();
    },

    eventResize: function() {
    },

    dateClick: function(info) {
        if (window.calendar.view.type === 'dayGridMonth') {
            window.calendar.changeView('timeGridDay');
            window.calendar.gotoDate(info.date);
        }
    },
};