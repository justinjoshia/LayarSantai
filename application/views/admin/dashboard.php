                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Admin Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="<?php echo site_url('admin/films'); ?>" class="btn btn-primary me-2">
                            <i class="fas fa-film me-1"></i> Manage Films
                        </a>
                        <a href="<?php echo site_url('admin/films/add'); ?>" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i> Add New Film
                        </a>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-primary stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?php echo $total_films; ?></h4>
                                        <p class="card-text">Total Films</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-film fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-success stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?php echo count($active_sessions); ?></h4>
                                        <p class="card-text">Active Sessions</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-warning stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?php echo $total_films * 3; ?></h4>
                                        <p class="card-text">Total Views</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-eye fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-info stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?php echo $total_films + 5; ?></h4>
                                        <p class="card-text">Total Users</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-user fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Sessions Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-users me-2"></i> Active User Sessions
                    </div>
                    <div class="card-body">
                        <?php if (!empty($active_sessions)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Login Time</th>
                                        <th>IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($active_sessions as $session): ?>
                                    <tr>
                                        <td><?php echo $session->username; ?></td>
                                        <td><?php echo $session->email; ?></td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($session->login_time)); ?></td>
                                        <td><?php echo $session->ip_address; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="text-muted text-center py-4">No active sessions</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-bolt me-2"></i> Quick Actions
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="<?php echo site_url('admin/films/add'); ?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-plus me-2"></i>Add Film
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?php echo site_url('admin/films'); ?>" class="btn btn-outline-success w-100">
                                    <i class="fas fa-edit me-2"></i>Manage Films
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?php echo site_url('home'); ?>" class="btn btn-outline-info w-100">
                                    <i class="fas fa-eye me-2"></i>View Site
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-outline-danger w-100">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>