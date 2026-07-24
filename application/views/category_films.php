<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">
            <?php echo $current_category; ?> Movies
            <span class="badge bg-primary ms-2"><?php echo count($films); ?> films</span>
        </h2>
        <a href="<?php echo site_url('home'); ?>" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i>Back to Home
        </a>
    </div>
    
    <?php if (!empty($films)): ?>
        <div class="row">
            <?php foreach ($films as $film): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="film-card">
                    <img src="<?php echo $film->thumbnail; ?>" class="film-thumbnail" alt="<?php echo $film->title; ?>">
                    <div class="film-info">
                        <div class="film-title"><?php echo $film->title; ?></div>
                        <div class="film-meta"><?php echo $film->release_year; ?> • <?php echo $film->category; ?></div>
                        <div class="film-meta small">
                            <?php echo floor($film->duration / 60); ?>h <?php echo $film->duration % 60; ?>m
                            <?php if ($film->genre): ?>
                                • <?php echo $film->genre; ?>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo site_url('home/film/' . $film->id); ?>" class="btn btn-primary btn-sm mt-2 w-100">
                            <i class="fas fa-play me-1"></i>Watch Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-film fa-3x text-muted mb-3"></i>
            <h4 class="text-light">No <?php echo $current_category; ?> Movies Found</h4>
            <p class="text-muted">We don't have any <?php echo $current_category; ?> movies in our collection yet.</p>
            <a href="<?php echo site_url('home'); ?>" class="btn btn-primary">
                <i class="fas fa-home me-2"></i>Browse All Movies
            </a>
        </div>
    <?php endif; ?>
</div>