
const InvitationHandler = {

    saveTimeslots: function() {
        let events = window.calendar.getEvents();
        let timeSlots = [];

        var collaboratorVal = $('#invitation_collaborator').val();
        var doctorVal = $('#invitation_doctor').val();

        // Validate inputs
        if (!collaboratorVal || !doctorVal) {
            Swal.close();
            Swal.fire('Erreur', 'Veuillez sélectionner un Collaborateur et Médecin.', 'error');
            return;
        }

        events.forEach(function (event) {
            if (event.extendedProps.isValid === true) {
                const start = event.start;
                const end = event.end;
                let type = event.extendedProps.visiteType;

                timeSlots.push({
                    type: type.trim(),
                    day: start.toISOString().split('T')[0],
                    startTime: start.toTimeString().slice(0, 5),
                    endTime: end ? end.toTimeString().slice(0, 5) : ''
                });
            }
        });

        if (timeSlots.length === 0) {
            Swal.close();
            Swal.fire('Erreur', 'Vous devez saisir des créneaux', 'error');
            return;
        }

        const payload = {
            invitation: {
                doctor: doctorVal,
                collaborator: collaboratorVal,
                timeSlots: timeSlots
            }
        };

        Swal.fire({
            title: "L'invitation est en cours d'envoi...",
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        this.sendToBackend(payload, events);
    },

    sendToBackend: function(payload, events) {
        $.ajax({
            url: '/api/save_invitation',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function(response) {
                InvitationHandler.handleSuccess(events);
            },
            error: function(res) {
                InvitationHandler.handleError(res);
            }
        });
    },

    handleSuccess: function(events) {
        $('#invitation_collaborator').val('').trigger('change');
        $('#invitation_doctor').val('').trigger('change');

        events.forEach(function (event) {
            if (event.extendedProps.isValid === true) {
                let title = event.title;
                event.setExtendedProp('isValid', false);
                event.setProp('title', "=== Invitation envoyée ! ===");
                event.setProp('backgroundColor', 'green');

                // Disable editing
                event.setProp('editable', false);
                event.setProp('durationEditable', false);
                event.setProp('startEditable', false);
                event.setProp('resourceEditable', false);

                // Reset title after delay
                setTimeout(() => {
                    event.setProp('title', title);
                }, 2000);
            }
        });

        Swal.close();
        Swal.fire('Succès', 'Invitation envoyée !', 'success');
    },

    handleError: function(res) {
        Swal.close();
        Swal.fire('Erreur', 'Une erreur est survenue.', 'error');
        console.error('Invitation error:', res);
    }
};