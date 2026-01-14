</div> <!-- Cierre de .main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggler = document.getElementById('sidebarToggler');

    sidebarToggler.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });
});
</script>
</body>
</html>