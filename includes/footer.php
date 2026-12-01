    </main>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.documentElement;
    const toggleBtn = document.getElementById('sidebarToggle');

    requestAnimationFrame(function () {
        root.classList.remove('sidebar-no-anim');
    });

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            root.classList.toggle('sidebar-is-collapsed');
            localStorage.setItem(
                'studioInvSidebarCollapsed',
                root.classList.contains('sidebar-is-collapsed') ? '1' : '0'
            );
        });
    }
});
</script>
</body>
</html>
