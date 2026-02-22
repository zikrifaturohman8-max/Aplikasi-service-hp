// Custom JavaScript for ServiceFlow

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Confirm delete function
function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
    return confirm(message);
}

// Format rupiah on input
function formatRupiah(input) {
    let value = input.value.replace(/[^,\d]/g, '');
    value = value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    input.value = 'Rp ' + value;
}

// Prevent form resubmission on refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}// Custom JavaScript for ServiceFlow

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Confirm delete function
function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
    return confirm(message);
}

// Format rupiah on input
function formatRupiah(input) {
    let value = input.value.replace(/[^,\d]/g, '');
    value = value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    input.value = 'Rp ' + value;
}

// Prevent form resubmission on refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}