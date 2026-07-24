<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Film</h1>
    <a href="<?php echo site_url('admin/films'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Films
    </a>
</div>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($film) && $film): ?>
<div class="card">
    <div class="card-header">
        <i class="fas fa-edit me-2"></i> Edit Film Information
    </div>
    <div class="card-body">
        <form method="post" action="<?php echo site_url('admin/films/edit/' . $film->id); ?>" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo set_value('title', $film->title); ?>" required>
                        <?php echo form_error('title', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category" class="form-label">Genre *</label>
                        <select class="form-control" id="category" name="category" required>
                            <option value="">Select Genre</option>
                            <option value="action" <?php echo set_select('category', 'action', $film->category == 'action'); ?>>Action</option>
                            <option value="comedy" <?php echo set_select('category', 'comedy', $film->category == 'comedy'); ?>>Comedy</option>
                            <option value="drama" <?php echo set_select('category', 'drama', $film->category == 'drama'); ?>>Drama</option>
                            <option value="horror" <?php echo set_select('category', 'horror', $film->category == 'horror'); ?>>Horror</option>
                            <option value="anime" <?php echo set_select('category', 'anime', $film->category == 'anime'); ?>>Anime</option>
                            <option value="romance" <?php echo set_select('category', 'romance', $film->category == 'romance'); ?>>Romance</option>
                        </select>
                        <?php echo form_error('category', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>
                </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description *</label>
                <textarea class="form-control" id="description" name="description" rows="4" 
                          required><?php echo set_value('description', $film->description); ?></textarea>
                <?php echo form_error('description', '<div class="text-danger small mt-1">', '</div>'); ?>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="release_year" class="form-label">Release Year *</label>
                        <input type="number" class="form-control" id="release_year" name="release_year" 
                               min="1900" max="2030" value="<?php echo set_value('release_year', $film->release_year); ?>" required>
                        <?php echo form_error('release_year', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="duration" class="form-label">Duration (minutes) *</label>
                        <input type="number" class="form-control" id="duration" name="duration" 
                               min="1" value="<?php echo set_value('duration', $film->duration); ?>" required>
                        <?php echo form_error('duration', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="director" class="form-label">Director *</label>
                        <input type="text" class="form-control" id="director" name="director" 
                               value="<?php echo set_value('director', $film->director); ?>" required>
                        <?php echo form_error('director', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="cast" class="form-label">Cast</label>
                <input type="text" class="form-control" id="cast" name="cast" 
                       value="<?php echo set_value('cast', $film->cast); ?>" 
                       placeholder="Actor 1, Actor 2, Actor 3...">
                <?php echo form_error('cast', '<div class="text-danger small mt-1">', '</div>'); ?>
            </div>

            <!-- FILE UPLOAD SECTION -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="thumbnail_file" class="form-label">Thumbnail Image</label>
                        <input type="file" class="form-control" id="thumbnail_file" name="thumbnail_file" 
                               accept="image/*">
                        <div class="form-text">
                            <?php if ($film->thumbnail_file): ?>
                                Current: <a href="<?php echo base_url('uploads/thumbnails/' . $film->thumbnail_file); ?>" target="_blank">View Uploaded Thumbnail</a>
                            <?php else: ?>
                                Upload new thumbnail (JPG, PNG, GIF - Max 2MB)
                            <?php endif; ?>
                        </div>
                        <?php echo form_error('thumbnail_file', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="video_file" class="form-label">Video File</label>
                        <input type="file" class="form-control" id="video_file" name="video_file" 
                               accept="video/*">
                        <div class="form-text">
                            <?php if ($film->video_file): ?>
                                Current: <a href="<?php echo base_url('uploads/videos/' . $film->video_file); ?>" target="_blank">View Uploaded Video</a>
                            <?php else: ?>
                                Upload new video (MP4, MOV - Max 500MB)
                            <?php endif; ?>
                        </div>
                        <?php echo form_error('video_file', '<div class="text-danger small mt-1">', '</div>'); ?>
                    </div>
                </div>
            </div>

            <!-- Opsional: Tetap ada URL sebagai fallback -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Thumbnail URL (Optional)</label>
                        <input type="url" class="form-control" id="thumbnail" name="thumbnail" 
                               value="<?php echo set_value('thumbnail', $film->thumbnail); ?>" 
                               placeholder="https://example.com/image.jpg">
                        <div class="form-text">Use if you don't want to upload file</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="video_url" class="form-label">Video URL (Optional)</label>
                        <input type="url" class="form-control" id="video_url" name="video_url" 
                               value="<?php echo set_value('video_url', $film->video_url); ?>" 
                               placeholder="https://example.com/video.mp4">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="featured" name="featured" value="1"
                           <?php echo set_checkbox('featured', '1', $film->featured == 1); ?>>
                    <label class="form-check-label" for="featured">
                        Feature this film on homepage
                    </label>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="<?php echo site_url('admin/films'); ?>" class="btn btn-secondary me-md-2">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update Film
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Preview Section -->
<div class="card mt-4">
    <div class="card-header">
        <i class="fas fa-eye me-2"></i> Live Preview
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div id="thumbnail-preview" class="text-center">
                    <?php if ($film->thumbnail_file): ?>
                        <img src="<?php echo site_url('uploads/thumbnails/' . $film->thumbnail_file); ?>" 
                             alt="Current Thumbnail" class="img-fluid rounded" style="max-height: 300px;">
                    <?php else: ?>
                        <img src="<?php echo $film->thumbnail; ?>" 
                             alt="Current Thumbnail" class="img-fluid rounded" style="max-height: 300px;">
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-8">
                <h4 id="title-preview"><?php echo htmlspecialchars($film->title); ?></h4>
                <p id="genre-preview" class="text-muted">
                    <?php echo $film->genre; ?> • 
                    <?php echo $film->release_year; ?> • 
                    <?php echo floor($film->duration / 60); ?>h <?php echo $film->duration % 60; ?>m
                </p>
                <p id="description-preview" class="mb-3"><?php echo htmlspecialchars($film->description); ?></p>
                <p><strong>Director:</strong> <span id="director-preview"><?php echo htmlspecialchars($film->director); ?></span></p>
                <p><strong>Cast:</strong> <span id="cast-preview"><?php echo $film->cast ? htmlspecialchars($film->cast) : '-'; ?></span></p>
                <p><strong>Video:</strong> 
                    <?php if ($film->video_file): ?>
                        <span class="badge bg-success">Uploaded File Available</span>
                    <?php elseif ($film->video_url): ?>
                        <span class="badge bg-info">URL Video Available</span>
                    <?php else: ?>
                        <span class="badge bg-warning">No Video Available</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Current Film Details -->
<div class="card mt-4">
    <div class="card-header">
        <i class="fas fa-info-circle me-2"></i> Current Film Details
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <?php if ($film->thumbnail_file): ?>
                    <img src="<?php echo site_url('uploads/thumbnails/' . $film->thumbnail_file); ?>" 
                         alt="<?php echo htmlspecialchars($film->title); ?>" class="img-fluid rounded">
                    <p class="text-center mt-2"><small class="text-muted">Uploaded Thumbnail</small></p>
                <?php else: ?>
                    <img src="<?php echo $film->thumbnail; ?>" 
                         alt="<?php echo htmlspecialchars($film->title); ?>" class="img-fluid rounded">
                    <p class="text-center mt-2"><small class="text-muted">URL Thumbnail</small></p>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <h4><?php echo htmlspecialchars($film->title); ?></h4>
                <p class="text-muted">
                    <?php echo $film->genre; ?> • 
                    <?php echo $film->release_year; ?> • 
                    <?php echo floor($film->duration / 60); ?>h <?php echo $film->duration % 60; ?>m
                </p>
                <p><?php echo htmlspecialchars($film->description); ?></p>
                <p><strong>Director:</strong> <?php echo htmlspecialchars($film->director); ?></p>
                <p><strong>Cast:</strong> <?php echo $film->cast ? htmlspecialchars($film->cast) : 'Not specified'; ?></p>
                <p><strong>Featured:</strong> 
                    <?php if ($film->featured): ?>
                        <span class="badge bg-success">Yes</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">No</span>
                    <?php endif; ?>
                </p>
                <p><strong>Video Source:</strong> 
                    <?php if ($film->video_file): ?>
                        <span class="badge bg-success">Uploaded File</span>
                    <?php elseif ($film->video_url): ?>
                        <span class="badge bg-info">URL</span>
                    <?php else: ?>
                        <span class="badge bg-warning">Not Available</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-2"></i>Film not found.
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live preview functionality for file uploads
    document.getElementById('thumbnail_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('thumbnail-preview').innerHTML = 
                    `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 300px;" alt="Thumbnail Preview">`;
            }
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('video_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Show video preview or just file info
                document.getElementById('video-preview-info').innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-video me-2"></i>New video selected: ${file.name}
                    </div>
                `;
            }
            reader.readAsDataURL(file);
        }
    });

    // Live preview for form fields
    document.getElementById('title').addEventListener('input', function() {
        document.getElementById('title-preview').textContent = this.value || '<?php echo htmlspecialchars($film->title); ?>';
    });

    document.getElementById('genre').addEventListener('input', function() {
        updateGenrePreview();
    });

    document.getElementById('release_year').addEventListener('input', function() {
        updateGenrePreview();
    });

    document.getElementById('duration').addEventListener('input', function() {
        updateGenrePreview();
    });

    document.getElementById('description').addEventListener('input', function() {
        document.getElementById('description-preview').textContent = this.value || '<?php echo htmlspecialchars($film->description); ?>';
    });

    document.getElementById('director').addEventListener('input', function() {
        document.getElementById('director-preview').textContent = this.value || '<?php echo htmlspecialchars($film->director); ?>';
    });

    document.getElementById('cast').addEventListener('input', function() {
        document.getElementById('cast-preview').textContent = this.value || '<?php echo $film->cast ? htmlspecialchars($film->cast) : "-"; ?>';
    });

    document.getElementById('thumbnail').addEventListener('input', function() {
        const preview = document.getElementById('thumbnail-preview');
        if (this.value) {
            preview.innerHTML = `<img src="${this.value}" class="img-fluid rounded" style="max-height: 300px;" alt="Thumbnail Preview">`;
        }
    });

    function updateGenrePreview() {
        const genre = document.getElementById('genre').value || '<?php echo $film->genre; ?>';
        const year = document.getElementById('release_year').value || '<?php echo $film->release_year; ?>';
        const duration = document.getElementById('duration').value || '<?php echo $film->duration; ?>';
        
        let durationText = 'Duration';
        if (duration) {
            const hours = Math.floor(duration / 60);
            const minutes = duration % 60;
            durationText = `${hours}h ${minutes}m`;
        }
        
        document.getElementById('genre-preview').textContent = `${genre} • ${year} • ${durationText}`;
    }

    // Video preview info section
    const videoPreviewSection = document.createElement('div');
    videoPreviewSection.id = 'video-preview-info';
    document.querySelector('.card-body .row').appendChild(videoPreviewSection);
</script>