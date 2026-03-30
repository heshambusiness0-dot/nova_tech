        </div><!-- /.admin-content -->
    </div><!-- /.admin-main -->
</div><!-- /.admin-layout -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('sidebarToggle');
    if (toggle) {
        toggle.addEventListener('click', function() {
            document.querySelector('.admin-layout').classList.toggle('sidebar-collapsed');
        });
    }
});

function autoSlug(nameInput, slugInput) {
    const name = document.getElementById(nameInput);
    const slug = document.getElementById(slugInput);
    if (name && slug) {
        name.addEventListener('input', function() {
            slug.value = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim();
        });
    }
}
</script>
</body>
</html>
