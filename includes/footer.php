<?php
/**
 * Student Project Collaboration Hub - Shared Footer Template
 */
require_once __DIR__ . '/../config/config.php';
?>
    
    <!-- Footer Section -->
    <footer>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Built with passion for developers.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="<?php echo BASE_URL; ?>" class="text-muted text-decoration-none px-2">Home</a></li>
                        <li class="list-inline-item"><a href="<?php echo BASE_URL; ?>views/projects/browse.php" class="text-muted text-decoration-none px-2">Browse</a></li>
                        <li class="list-inline-item"><a href="#" class="text-muted text-decoration-none px-2">Privacy</a></li>
                        <li class="list-inline-item"><a href="#" class="text-muted text-decoration-none px-2">Terms</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Global Custom JavaScript Functions -->
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>
