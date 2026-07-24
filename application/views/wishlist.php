<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">
            <i class="fas fa-heart me-2 text-danger"></i>My Wishlist
        </h2>
        <a href="<?php echo site_url('home'); ?>" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i>Back to Home
        </a>
    </div>

    <?php if (!empty($wishlist_films)): ?>
        <div class="row">
            <?php foreach ($wishlist_films as $film): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="film-card">
                    <img src="<?php echo !empty($film->thumbnail_file) ? base_url('uploads/thumbnails/' . $film->thumbnail_file) : $film->thumbnail; ?>" 
                         class="film-thumbnail" alt="<?php echo $film->title; ?>">
                    <div class="film-info">
                        <div class="film-title"><?php echo $film->title; ?></div>
                        <div class="film-meta"><?php echo $film->release_year; ?> • <?php echo $film->category; ?></div>
                        <div class="film-meta small">
                            <?php echo floor($film->duration / 60); ?>h <?php echo $film->duration % 60; ?>m
                        </div>
                        <div class="film-meta small text-muted">
                            Added: <?php echo date('M j, Y', strtotime($film->added_date)); ?>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <a href="<?php echo site_url('home/film/' . $film->id); ?>" class="btn btn-primary btn-sm flex-fill">
                                <i class="fas fa-play me-1"></i>Watch
                            </a>
                            <button class="btn btn-outline-danger btn-sm" onclick="removeFromWishlist(<?php echo $film->id; ?>, this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-heart fa-3x text-muted mb-3"></i>
            <h4 class="text-light">Your Wishlist is Empty</h4>
            <p class="text-muted">Start adding films to your wishlist to watch them later.</p>
            <a href="<?php echo site_url('home'); ?>" class="btn btn-primary">
                <i class="fas fa-film me-2"></i>Browse Movies
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
function removeFromWishlist(filmId, button) {
    if (!confirm('Remove this film from your wishlist?')) return;
    
    const card = button.closest('.col-xl-3');
    
    fetch(`<?php echo site_url('home/toggle_wishlist/'); ?>${filmId}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'removed') {
                card.style.opacity = '0';
                setTimeout(() => {
                    card.remove();
                    // Reload if no films left
                    if (document.querySelectorAll('.film-card').length === 0) {
                        location.reload();
                    }
                }, 300);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing from wishlist');
        });
}
</script>