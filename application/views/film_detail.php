<div class="container mt-4">
    <?php if (isset($film) && $film): ?>
    <div class="row">
        <!-- Video Player Section -->
        <div class="col-12 mb-4">
            <div class="player-container">
                <div class="ratio ratio-16x9">
                    <?php if ($film->video_file): ?>
                        <!-- Play video from uploaded file -->
                        <video controls poster="<?php echo !empty($film->thumbnail_file) ? base_url('uploads/thumbnails/' . $film->thumbnail_file) : $film->thumbnail; ?>" 
                            class="w-100" id="mainVideo">
                            <source src="<?php echo base_url('uploads/videos/' . $film->video_file); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php elseif ($film->video_url): ?>
                        <!-- Play video from URL -->
                        <video controls poster="<?php echo !empty($film->thumbnail_file) ? base_url('uploads/thumbnails/' . $film->thumbnail_file) : $film->thumbnail; ?>" 
                            class="w-100" id="mainVideo">
                            <source src="<?php echo $film->video_url; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-dark text-light" style="height: 400px;">
                            <div class="text-center">
                                <i class="fas fa-video-slash fa-3x mb-3 text-muted"></i>
                                <h4 class="text-light">Video Not Available</h4>
                                <p class="text-muted">This film is currently unavailable for streaming.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Video Controls -->
                <?php if ($film->video_file || $film->video_url): ?>
                <div class="video-controls bg-dark p-3 d-flex justify-content-between align-items-center">
                    <div class="video-info">
                        <h5 class="text-light mb-0">Now Playing...</h5>
                        <small class="text-muted"><?php echo htmlspecialchars($film->title); ?></small>
                    </div>
                    <div class="control-buttons">
                        <button class="btn btn-sm btn-outline-light me-2" onclick="togglePlay()" id="playBtn">
                            <i class="fas fa-play me-1"></i>Play
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="toggleFullscreen()">
                            <i class="fas fa-expand me-1"></i>Fullscreen
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Film Details Section - DIPINDAHKAN KE BAWAH VIDEO -->
            <div class="film-details mt-4">
                <!-- Film Header -->
                <div class="film-header mb-4">
                    <h1 class="text-light fw-bold mb-2"><?php echo htmlspecialchars($film->title); ?></h1>
                    <div class="film-meta d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-primary fs-6"><?php echo $film->release_year; ?></span>
                        <span class="badge bg-secondary fs-6">
                            <?php echo floor($film->duration / 60); ?>h <?php echo $film->duration % 60; ?>m
                        </span>
                        <span class="badge bg-success fs-6"><?php echo htmlspecialchars($film->category); ?></span>
                        <?php if ($film->featured): ?>
                            <span class="badge bg-warning fs-6">Featured</span>
                        <?php endif; ?>
                    </div>
                </div>


                        <!-- React Wishlist Button -->
                        <?php
                        $in_wishlist = false;
                        if ($this->session->userdata('logged_in')) {
                            $this->load->model('Wishlist_model');
                            $in_wishlist = $this->Wishlist_model->is_in_wishlist(
                                $this->session->userdata('user_id'),
                                $film->id
                            );
                        }
                        ?>
                        <div
                            id="wishlist-react"
                            class="d-inline-block"
                            data-film-id="<?php echo $film->id; ?>"
                            data-logged-in="<?php echo $this->session->userdata('logged_in') ? '1' : '0'; ?>"
                            data-in-wishlist="<?php echo $in_wishlist ? '1' : '0'; ?>"
                            data-toggle-url="<?php echo site_url('home/toggle_wishlist/' . $film->id); ?>"
                        ></div>
                        <button class="btn btn-outline-secondary">
                            <i class="fas fa-share me-2"></i>Share
                        </button>
                    </div>
                </div>

                <!-- Film Information -->
                <div class="film-info">
                    <h4 class="text-light mb-3">Overview</h4>
                    <p class="text-light fs-6 lh-base mb-4"><?php echo nl2br(htmlspecialchars($film->description)); ?></p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <h6 class="text-primary mb-1"><i class="fas fa-user-tie me-2"></i>Director</h6>
                                <p class="text-light mb-0"><?php echo htmlspecialchars($film->director); ?></p>
                            </div>
                            
                            <div class="info-item mb-3">
                                <h6 class="text-primary mb-1"><i class="fas fa-users me-2"></i>Cast</h6>
                                <p class="text-light mb-0">
                                    <?php echo $film->cast ? htmlspecialchars($film->cast) : '<span class="text-muted">Not specified</span>'; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <h6 class="text-primary mb-1"><i class="fas fa-calendar me-2"></i>Release Year</h6>
                                <p class="text-light mb-0"><?php echo $film->release_year; ?></p>
                            </div>
                            
                            <div class="info-item mb-3">
                                <h6 class="text-primary mb-1"><i class="fas fa-clock me-2"></i>Duration</h6>
                                <p class="text-light mb-0">
                                    <?php echo floor($film->duration / 60); ?> hours <?php echo $film->duration % 60; ?> minutes
                                </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

    <!-- Related Films Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="section-header d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">You Might Also Like</h2>
                <a href="<?php echo base_url('home'); ?>" class="btn btn-outline-primary btn-sm">
                    Browse All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            
            <div class="row">
                <?php 
                // Get related films (all films except current one, limit to 4)
                $related_films = [];
                if (isset($all_films) && is_array($all_films)) {
                    foreach ($all_films as $related_film) {
                        if ($related_film->id != $film->id) {
                            $related_films[] = $related_film;
                        }
                    }
                    $related_films = array_slice($related_films, 0, 4);
                }
                
                if (!empty($related_films)): 
                    foreach ($related_films as $related_film): 
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="film-card related-film">
                        <div class="film-poster">
                            <img src="<?php echo !empty($related_film->thumbnail_file) ? base_url('uploads/thumbnails/' . $related_film->thumbnail_file) : $related_film->thumbnail; ?>" 
                                 class="film-thumbnail" 
                                 alt="<?php echo htmlspecialchars($related_film->title); ?>"
                                 onerror="this.src='https://via.placeholder.com/300x450/333333/ffffff?text=No+Image'">
                            <div class="film-overlay">                                              
                                <a href="<?php echo base_url('home/film/' . $related_film->id); ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-play me-1"></i>Watch
                                </a>
                            </div>
                        </div>
                        <div class="film-content">
                            <h6 class="film-title"><?php echo htmlspecialchars($related_film->title); ?></h6>
                            <div class="film-meta">
                                <span class="year"><?php echo $related_film->release_year; ?></span>
                                <span class="dot">•</span>
                                <span class="genre"><?php echo $related_film->category; ?></span>
                            </div>
                            <p class="film-description small text-muted mt-2">
                                <?php echo strlen($related_film->description) > 80 ? 
                                    substr($related_film->description, 0, 80) . '...' : 
                                    $related_film->description; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php 
                    endforeach; 
                else: 
                ?>
                <div class="col-12">
                    <div class="empty-state text-center py-5">
                        <i class="fas fa-film fa-3x text-muted mb-3"></i>
                        <h5 class="text-light">No related films found</h5>
                        <p class="text-muted">Discover more great content in our library.</p>
                        <a href="<?php echo base_url('home'); ?>" class="btn btn-primary">
                            <i class="fas fa-explore me-2"></i>Browse Movies
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="error-state text-center py-5">
        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
        <h2 class="text-light">Film Not Found</h2>
        <p class="text-muted mb-4">The film you're looking for doesn't exist or has been removed.</p>
        <a href="<?php echo base_url('home'); ?>" class="btn btn-primary">
            <i class="fas fa-home me-2"></i>Back to Home
        </a>
    </div>
    <?php endif; ?>
</div>

<script>
function playVideo() {
    const video = document.getElementById('mainVideo');
    if (video) {
        video.play();
        document.getElementById('playBtn').innerHTML = '<i class="fas fa-pause me-1"></i>Pause';
    }
}

function togglePlay() {
    const video = document.getElementById('mainVideo');
    const button = document.getElementById('playBtn');
    
    if (video.paused) {
        video.play();
        button.innerHTML = '<i class="fas fa-pause me-1"></i>Pause';
    } else {
        video.pause();
        button.innerHTML = '<i class="fas fa-play me-1"></i>Play';
    }
}

function toggleFullscreen() {
    const video = document.getElementById('mainVideo');
    if (video.requestFullscreen) {
        video.requestFullscreen();
    } else if (video.webkitRequestFullscreen) {
        video.webkitRequestFullscreen();
    } else if (video.msRequestFullscreen) {
        video.msRequestFullscreen();
    }
}

// Video event listeners
document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('mainVideo');
    const button = document.getElementById('playBtn');
    
    if (video && button) {
        video.addEventListener('play', function() {
            button.innerHTML = '<i class="fas fa-pause me-1"></i>Pause';
        });
        
        video.addEventListener('pause', function() {
            button.innerHTML = '<i class="fas fa-play me-1"></i>Play';
        });
        
        video.addEventListener('ended', function() {
            button.innerHTML = '<i class="fas fa-redo me-1"></i>Replay';
        });
    }
});

</script>

<script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="<?php echo base_url('assets/js/react/wishlist-button.js'); ?>"></script>

<style>
/* Player Container */
.player-container {
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    border: 1px solid #333;
}

.video-controls {
    border-top: 1px solid #333;
}

/* Film Details */
.film-details {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    padding: 2rem;
    border-radius: 12px;
    border: 1px solid #333;
}

.film-header h1 {
    font-size: 1.8rem;
    line-height: 1.2;
}

.film-meta .badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.8rem;
}

/* Action Buttons */
.action-buttons .btn {
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.action-buttons .btn:hover {
    transform: translateY(-2px);
}

/* Info Grid */
.info-grid {
    display: grid;
    gap: 1rem;
}

.info-item {
    padding-bottom: 1rem;
    border-bottom: 1px solid #333;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item h6 {
    font-size: 0.9rem;
    font-weight: 600;
}

/* Film Cards */
.film-card.related-film {
    background: #1a1a1a;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid #333;
    height: 100%;
}

.film-card.related-film:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(229, 9, 20, 0.2);
    border-color: #e50914;
}

.film-poster {
    position: relative;
    overflow: hidden;
}

.film-thumbnail {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.film-card:hover .film-thumbnail {
    transform: scale(1.05);
}

.film-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.film-card:hover .film-overlay {
    opacity: 1;
}

.film-content {
    padding: 1.2rem;
}

.film-title {
    font-weight: 600;
    color: #fff;
    margin-bottom: 0.5rem;
    font-size: 1rem;
    line-height: 1.3;
}

.film-meta {
    color: #b3b3b3;
    font-size: 0.8rem;
}

.film-meta .dot {
    margin: 0 0.5rem;
}

.film-description {
    line-height: 1.4;
}

/* Section Title */
.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #fff;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 50px;
    height: 3px;
    background: #4361d9ff;
    border-radius: 2px;
}

/* Ratings */
.ratings {
    border: 1px solid #333;
}

.rating-item {
    padding: 0.5rem;
}

/* Empty States */
.empty-state, .error-state {
    background: #1a1a1a;
    border-radius: 12px;
    padding: 3rem 2rem;
    border: 1px solid #333;
}

/* Responsive Design */
@media (max-width: 768px) {
    .film-header h1 {
        font-size: 1.5rem;
    }
    
    .action-buttons .d-md-flex {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        margin-bottom: 0.5rem;
    }
}
</style>
