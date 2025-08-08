document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    const rawData = calendarEl.dataset.appointments;
    const appointments = JSON.parse(rawData);

    const events = appointments.map(app => ({
        id: app.identifier,
        title: app.collaborator?.displayName ?? app.collaborator?.cn ?? "Inconnu",
        start: app.startTime,
        end: app.endTime,
        backgroundColor: (
            app.visitType === "Visite médicale périodique" ? "#28a745" :
                app.visitType === "Visite de reprise" ? "#ffc107" :
                    app.visitType === "Visite d'embauche" ? "#007bff" : "#6c757d"
        ),
        textColor: '#fff',
        extendedProps: {
            collaboratorName: app.collaborator?.displayName ?? "Inconnu",
            doctorName: app.doctor?.displayName ?? "Non assigné",
            visitType: app.visitType,
            appointmentId: app.identifier,
        }
    }));

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridDay,timeGridWeek'
        },
        locale: 'fr',
        firstDay: 1,
        themeSystem: 'bootstrap',
        height: 'auto',
        slotMinTime: '07:00:00',
        slotMaxTime: '19:00:00',
        hiddenDays: [0, 6],
        events: events,
        eventClick: function (info) {
            const props = info.event.extendedProps;
            alert("Rendez-vous avec " + props.collaboratorName + " pour une " + props.visitType);
        }
    });

    calendar.render();
});
