// Sidebar toggle for mobile
const toggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');
if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', (e) => {
        if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== toggle) {
            sidebar.classList.remove('open');
        }
    });
}

// Confirm delete
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this expense?')) {
        window.location.href = 'delete.php?id=' + id;
    }
}

// AJAX delete (used from expense list)
function ajaxDelete(id, row) {
    if (!confirm('Delete this expense?')) return;
    fetch('delete.php?id=' + id + '&ajax=1')
        .then(r => r.json())
        .then(data => {
            if (data.success) row.remove();
            else alert('Failed to delete');
        });
}
