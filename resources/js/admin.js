document.addEventListener('DOMContentLoaded', function() {
    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            const confirmed = confirm('Czy na pewno chcesz usunąć ten przedmiot? Tej operacji nie można cofnąć.');

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});
