<?php
/**
 * Student Project Collaboration Hub - Welcome Page
 */
$title = "Discover & Build Together";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero / Landing Section -->
<section class="hero-section d-flex align-items-center">
    <div class="container text-center animate-fade-in-up">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge badge-custom badge-verified mb-3">
                    <i class="fa-solid fa-fire me-1 text-warning"></i> Next-Gen Collaborative Hub
                </span>
                <h1 class="hero-title mb-4">
                    Empower Your Ideas. <br>Find the Perfect <span class="hero-highlight">Project Partners</span>
                </h1>
                <p class="text-muted fs-5 mb-5">
                    Connect with other students and developers. Form dedicated teams, assign milestones, monitor contributions, and automatically publish verified professional portfolios.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="<?php echo BASE_URL; ?>views/auth/register.php" class="btn btn-primary-custom py-3 px-4">Get Started Free</a>
                    <a href="<?php echo BASE_URL; ?>views/projects/browse.php" class="btn btn-secondary-custom py-3 px-4">Explore Projects</a>
                </div>
            </div>
        </div>

        <!-- Metrics Dashboard Preview (Glassmorphic) -->
        <div class="row justify-content-center mt-5 pt-4">
            <div class="col-md-10">
                <div class="glass-card">
                    <div class="row text-center">
                        <div class="col-sm-4 border-end border-glass mb-4 mb-sm-0">
                            <h3 class="hero-highlight mb-2 fs-1">150+</h3>
                            <span class="text-muted text-uppercase small font-monospace">Active Projects</span>
                        </div>
                        <div class="col-sm-4 border-end border-glass mb-4 mb-sm-0">
                            <h3 class="hero-highlight mb-2 fs-1">1.2K+</h3>
                            <span class="text-muted text-uppercase small font-monospace">Talented Developers</span>
                        </div>
                        <div class="col-sm-4">
                            <h3 class="hero-highlight mb-2 fs-1">98%</h3>
                            <span class="text-muted text-uppercase small font-monospace">Success Rate</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
