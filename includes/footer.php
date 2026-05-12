</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">&copy; 2025 Student Job Portal. Built for Web Engineering CEP.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="footer-link">Privacy</a>
                <span class="footer-divider">|</span>
                <a href="#" class="footer-link">Terms</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Auto-dismiss flash messages -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const flash = document.getElementById('flash-alert');
    if (flash) {
        setTimeout(() => {
            flash.classList.remove('show');
            setTimeout(() => flash.remove(), 300);
        }, 4000);
    }
});
</script>
</body>
</html>
