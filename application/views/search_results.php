<div class="container mt-4">
    <h2 class="section-title">
        Search Results for "<?php echo htmlspecialchars($search_term); ?>"
    </h2>
    
    <?php if (!empty($films)): ?>
        <p class="text-muted mb-4">Found <?php echo count($films); ?> result(s)</p>
        
        <div class="row">
            <?php foreach ($films as $film): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="film-card">
                    <img src="<?php echo $film->thumbnail; ?>" class="film-thumbnail" alt="<?php echo $film->title; ?>">
                    <div class="film-info">
                        <div class="film-title"><?php echo $film->title; ?></div>
                        <div class="film-meta"><?php echo $film->release_year; ?> • <?php echo $film->genre; ?></div>
                        <div class="film-meta small">Director: <?php echo $film->director; ?></div>
                        <a href="<?php echo site_url('home/film/' . $film->id); ?>" class="btn btn-primary btn-sm mt-2 w-100">
                            <i class="fas fa-play me-1"></i>Watch Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-search me-2"></i>
            No films found for "<?php echo htmlspecialchars($search_term); ?>". 
            <a href="<?php echo site_url('home'); ?>" class="alert-link">Browse all films</a>.
        </div>
    <?php endif; ?>
</div>