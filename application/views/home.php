<!-- Hero Section -->
<section class="hero-section">
    <!-- Background Slideshow -->
    <div class="hero-slideshow">
        <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')"></div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')"></div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1595769816263-9b910be24d5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')"></div>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="col-lg-6 hero-content">
                <h1 class="display-4 fw-bold">Film Terbaik dan Akses Penuh Tanpa Biaya</h1>
                <p class="lead mb-4">Tonton gratis, di mana pun Anda suka. Cukup login untuk mulai streaming. Hiburan tanpa batas menanti!</p>
                <a href="#featured" class="btn btn-primary btn-lg"><i class="fas fa-play me-2"></i>Watch Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Films -->
<div class="container mt-5" id="featured">
    <h2 class="section-title">Featured Films</h2>
    <div class="row">
        <?php if (!empty($featured_films)): ?>
            <?php foreach ($featured_films as $film): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="film-card">
                    <img src="<?php echo $film->thumbnail; ?>" class="film-thumbnail" alt="<?php echo $film->title; ?>">
                    <div class="film-info">
                        <div class="film-title"><?php echo $film->title; ?></div>
                        <div class="film-meta"><?php echo $film->release_year; ?> • <?php echo $film->genre; ?></div>
                        <div class="film-meta small"><?php echo floor($film->duration / 60); ?>h <?php echo $film->duration % 60; ?>m</div>
                        <a href="<?php echo site_url('home/film/' . $film->id); ?>" class="btn btn-primary btn-sm mt-2 w-100">
                            <i class="fas fa-play me-1"></i>Watch Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>No featured films available.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- All Films -->
<div class="container mt-5">
    <h2 class="section-title">All Films</h2>
    <div class="row">
        <?php if (!empty($all_films)): ?>
            <?php foreach ($all_films as $film): ?>
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="film-card">
                    <img src="<?php echo $film->thumbnail; ?>" class="film-thumbnail" alt="<?php echo $film->title; ?>">
                    <div class="film-info">
                        <div class="film-title"><?php echo $film->title; ?></div>
                        <div class="film-meta"><?php echo $film->release_year; ?></div>
                        <a href="<?php echo site_url('home/film/' . $film->id); ?>" class="btn btn-outline-primary btn-sm mt-2 w-100">
                            <i class="fas fa-info-circle me-1"></i>Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>No films available.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>