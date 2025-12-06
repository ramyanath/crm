<?php include APP_ROOT . '/app/Views/layout/header.php'; ?>

<div id="leads" class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fas fa-users me-2"></i>Lead Management</h4>
        <div class="action-buttons">
            <a href="<?php echo APP_URL; ?>/leads/add" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add Lead
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="<?php echo APP_URL; ?>/leads" class="row g-3">
                <div class="col-md-3">
                    <label>Search</label>
                    <input type="text" name="search" class="form-control" 
                           value="<?php echo htmlspecialchars($filters['search']); ?>">
                </div>
                <!-- More filters -->
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 me-2">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <a href="<?php echo APP_URL; ?>/leads" class="btn btn-outline-secondary">
                        <i class="fas fa-refresh me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Leads Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Source</th>
                            <th>Assigned To</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $lead): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($lead['name']); ?></td>
                            <td><?php echo htmlspecialchars($lead['email']); ?></td>
                            <td><?php echo htmlspecialchars($lead['phone']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    switch($lead['status']) {
                                        case 'New': echo 'primary'; break;
                                        case 'In Progress': echo 'warning'; break;
                                        case 'Converted': echo 'success'; break;
                                        default: echo 'secondary';
                                    }
                                ?>"><?php echo $lead['status']; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($lead['source']); ?></td>
                            <td><?php echo htmlspecialchars($lead['assigned_name'] ?? 'Unassigned'); ?></td>
                            <td>
                                <a href="<?php echo APP_URL; ?>/leads/edit/<?php echo $lead['id']; ?>" 
                                   class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($_SESSION['user_role'] === ROLE_ADMIN): ?>
                                <a href="<?php echo APP_URL; ?>/leads/delete/<?php echo $lead['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include APP_ROOT . '/app/Views/layout/footer.php'; ?>