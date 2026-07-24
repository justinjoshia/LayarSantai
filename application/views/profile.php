<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card film-card" style="transform: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, #3651c4 100%); border: none;">
                    <h4 class="card-title mb-0 text-light">
                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                    </h4>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i><?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?php echo site_url('home/profile'); ?>">
                        <!-- Personal Information -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Personal Information
                            </h5>
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control search-box" id="username" 
                                       value="<?php echo htmlspecialchars($user->username); ?>" readonly>
                                <div class="form-text text-muted">Username cannot be changed</div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control search-box" id="email" 
                                       value="<?php echo htmlspecialchars($user->email); ?>" readonly>
                                <div class="form-text text-muted">Email cannot be changed</div>
                            </div>

                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control search-box" id="full_name" name="full_name"
                                       value="<?php echo set_value('full_name', $user->full_name ?? ''); ?>"
                                       placeholder="Enter your full name">
                                <?php echo form_error('full_name', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>
                        </div>

                        <!-- Change Password -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-lock me-2"></i>Change Password
                            </h5>
                            <p class="text-muted small mb-3">Leave password fields empty if you don't want to change password</p>

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control search-box" id="current_password" name="current_password"
                                       placeholder="Enter current password">
                                <?php echo form_error('current_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control search-box" id="new_password" name="new_password"
                                       placeholder="Enter new password (min. 6 characters)">
                                <?php echo form_error('new_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control search-box" id="confirm_password" name="confirm_password"
                                       placeholder="Confirm new password">
                                <?php echo form_error('confirm_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>
                        </div>

                        <!-- Account Information -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Account Information
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <strong class="text-light">Role:</strong>
                                        <span class="badge bg-<?php echo $user->role == 'admin' ? 'warning' : 'primary'; ?> ms-2">
                                            <?php echo ucfirst($user->role); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <strong class="text-light">Member since:</strong>
                                        <span class="text-muted">
                                            <?php echo date('M j, Y', strtotime($user->created_at)); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill" style="transform: none;">
                                <i class="fas fa-save me-2"></i>Update Profile
                            </button>
                            <a href="<?php echo site_url('home'); ?>" class="btn btn-secondary" style="transform: none;">
                                <i class="fas fa-arrow-left me-2"></i>Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    background-color: var(--dark);
    color: var(--light);
    /* Hapus transform dan transition */
}

.card-header {
    background: linear-gradient(135deg, var(--primary) 0%, #3651c4 100%);
    color: var(--light);
    border-radius: 12px 12px 0 0 !important;
    padding: 1.5rem;
    border: none;
    /* Hapus transition */
}

.card-title {
    font-weight: 600;
    color: var(--light);
}

.form-label {
    font-weight: 500;
    color: var(--light);
    margin-bottom: 0.5rem;
}

.form-control {
    border: 1px solid var(--dark-gray);
    border-radius: 8px;
    padding: 0.75rem;
    background-color: var(--dark);
    color: var(--light);
    /* Hapus transition */
}

.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(67, 97, 217, 0.25);
    background-color: var(--dark);
    color: var(--light);
    /* Hapus transform */
}

.form-control:read-only {
    background-color: var(--darker);
    border-color: var(--dark-gray);
    color: var(--gray);
}

.btn {
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    /* Hapus transition dan transform */
    border: none;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary) 0%, #3651c4 100%);
    color: white;
}

.btn-primary:hover {
    /* Hapus transform dan box-shadow yang berlebihan */
    background: linear-gradient(135deg, #3651c4 0%, #2a3fa1 100%);
    color: white;
}

.btn-secondary {
    background-color: var(--dark-gray);
    color: var(--light);
    border: 1px solid var(--dark-gray);
}

.btn-secondary:hover {
    background-color: var(--gray);
    color: var(--light);
    /* Hapus transform */
}

.alert {
    border: none;
    border-radius: 8px;
    background-color: var(--dark);
    color: var(--light);
    border-left: 4px solid;
}

.alert-success {
    border-left-color: #28a745;
    background-color: rgba(40, 167, 69, 0.1);
}

.alert-danger {
    border-left-color: #dc3545;
    background-color: rgba(220, 53, 69, 0.1);
}

.text-primary {
    color: var(--primary) !important;
}

.text-light {
    color: var(--light) !important;
}

.text-muted {
    color: var(--gray) !important;
}

.badge {
    font-weight: 500;
}

/* Light mode adjustments */
[data-theme="light"] .card {
    background-color: white;
    border: 1px solid var(--dark-gray);
    color: var(--light);
}

[data-theme="light"] .form-control {
    background-color: white;
    border-color: var(--dark-gray);
    color: var(--light);
}

[data-theme="light"] .form-control:focus {
    background-color: white;
    border-color: var(--primary);
    color: var(--light);
}

[data-theme="light"] .form-control:read-only {
    background-color: #f8f9fa;
    color: #6c757d;
}

[data-theme="light"] .btn-secondary {
    background-color: #6c757d;
    color: white;
    border: 1px solid #6c757d;
}

[data-theme="light"] .btn-secondary:hover {
    background-color: #5a6268;
    color: white;
}

[data-theme="light"] .alert {
    background-color: #f8f9fa;
    color: var(--light);
}

[data-theme="light"] .text-light {
    color: var(--light) !important;
}

@media (max-width: 768px) {
    .container {
        padding: 0 15px;
    }
    
    .card-body {
        padding: 1.25rem;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
}
</style>