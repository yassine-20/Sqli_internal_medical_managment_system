
export const InvitationHandler = {

    saveTimeslots: function() {
        let events = window.calendar.getEvents();
        let timeSlots = [];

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
            Swal.fire({
                title: 'Erreur',
                text: 'Vous devez saisir des créneaux',
                icon: 'error',
                confirmButtonColor: '#007BFF'
            });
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
                event.setExtendedProp('isFromBackend', true);
                event.setProp('title', "*** Invitation envoyée ! ***");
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
        Swal.fire({
            title: 'Succès',
            text: 'Invitation envoyée !',
            icon: 'success',
            confirmButtonColor: '#007BFF'
        });
    },

    handleError: function(res) {
        Swal.close();
        Swal.fire({
            title: 'Erreur',
            text: 'Une erreur est survenue.',
            icon: 'error',
            confirmButtonColor: '#007BFF'
        });
        console.error('Invitation error:', res);
    }
};