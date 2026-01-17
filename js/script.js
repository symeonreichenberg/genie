<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('#mainNavCollapse .nav-link');
    const navCollapse = document.getElementById('mainNavCollapse');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            const bsCollapse = bootstrap.Collapse.getInstance(navCollapse)
                || new bootstrap.Collapse(navCollapse, { toggle: false });

            bsCollapse.hide();
        });
    });
});
</script>
