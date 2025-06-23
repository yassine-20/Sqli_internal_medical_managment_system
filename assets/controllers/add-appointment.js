$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();

    $('#appointmentForm').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const collaboratorText = $('#appointment_collaborator option:selected').text();
        const doctorText = $('#appointment_doctor option:selected').text();
        const dateVal = $('#appointment_visitDate').val();
        const typeText = $('#appointment_visitType option:selected').text();

        $('#modalCollaborator').text(collaboratorText);
        $('#modalDoctor').text(doctorText);
        $('#modalDatetime').text(dateVal);
        $('#modalVisitType').text(typeText);

        $('#confirmModal').modal('show');
    });

    $('#confirmSubmit').on('click', function() {
        $('#confirmModal').modal('hide');
        const $form = $('#appointmentForm');
        $('#submitButton').prop('disabled', true);
        $('#loadingSpinner').removeClass('d-none');
        $form.off('submit').submit();
    });
});
