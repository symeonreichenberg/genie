        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
            
            document.querySelectorAll('.flicker').forEach(el => {
                const text = el.textContent;
                el.textContent = '';

                [...text].forEach(char => {
                  const span = document.createElement('span');
                  span.textContent = char === ' ' ? '\u00A0' : char;

                  span.style.animationDelay = `${Math.random() * 3}s`;
                  span.style.animationDuration = `${2 + Math.random() * 3}s`;

                  el.appendChild(span);
                });
              });
            </script>
    </body>
</html>