                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Films</h1>
                    <a href="<?php echo site_url('admin/films/add'); ?>" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i> Add New Film
                    </a>
                </div>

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

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-film me-2"></i> All Films
                    </div>
                    <div class="card-body">
                        <?php if (!empty($films)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Thumbnail</th>
                                        <th>Title</th>
                                        <th>Genre</th>
                                        <th>Year</th>
                                        <th>Duration</th>
                                        <th>Featured</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($films as $film): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo $film->thumbnail; ?>" alt="<?php echo $film->title; ?>" 
                                                 style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px;">
                                        </td>
                                        <td>
                                            <strong><?php echo $film->title; ?></strong>
                                            <br><small class="text-muted"><?php echo $film->director; ?></small>
                                        </td>
                                        <td><?php echo $film->genre; ?></td>
                                        <td><?php echo $film->release_year; ?></td>
                                        <td><?php echo floor($film->duration / 60); ?>h <?php echo $film->duration % 60; ?>m</td>
                                        <td>
                                            <?php if ($film->featured): ?>
                                                <span class="badge bg-success">Yes</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">No</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?php echo site_url('home/film/' . $film->id); ?>" 
                                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo site_url('admin/films/edit/' . $film->id); ?>" 
                                                   class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="<?php echo site_url('admin/films/delete/' . $film->id); ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this film?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-film fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No films found</h5>
                            <p class="text-muted">Get started by adding your first film.</p>
                            <a href="<?php echo site_url('admin/films/add'); ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Add First Film
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>