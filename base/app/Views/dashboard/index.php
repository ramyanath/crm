<?php include APP_ROOT . '/app/Views/layout/header.php'; ?>

<div id="dashboard" class="mb-5">
    <h4><i class="fas fa-tachometer-alt me-2"></i>Dashboard Overview</h4>
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Leads</h5>
                            <h2 class="text-primary"><?php echo $stats['total_leads']; ?></h2>
                        </div>
                        <div class="text-primary">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- More stats cards -->
    </div>
</div>

<?php include APP_ROOT . '/app/Views/layout/footer.php'; ?>