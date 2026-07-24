                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Add New Film</h1>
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

                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-plus me-2"></i> Film Information
                    </div>
                    <div class="card-body">
                        <form method="post" action="<?php echo site_url('admin/films/add'); ?>" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" 
                                            value="<?php echo set_value('title'); ?>" required>
                                        <?php echo form_error('title', '<div class="text-danger small mt-1">', '</div>'); ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Genre *</label>
                                        <select class="form-control" id="category" name="category" required>
                                            <option value="">Select Genre</option>
                                            <option value="action" <?php echo set_select('category', 'action'); ?>>Action</option>
                                            <option value="comedy" <?php echo set_select('category', 'comedy'); ?>>Comedy</option>
                                            <option value="drama" <?php echo set_select('category', 'drama'); ?>>Drama</option>
                                            <option value="horror" <?php echo set_select('category', 'horror'); ?>>Horror</option>
                                            <option value="anime" <?php echo set_select('category', 'anime'); ?>>Anime</option> 
                                            <option value="romance" <?php echo set_select('category', 'romance'); ?>>Romance</option>
                                        </select>
                                        <?php echo form_error('category', '<div class="text-danger small mt-1">', '</div>'); ?>
                                    </div>
                                </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                        required><?php echo set_value('description'); ?></textarea>
                                <?php echo form_error('description', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="release_year" class="form-label">Release Year *</label>
                                        <input type="number" class="form-control" id="release_year" name="release_year" 
                                            min="1900" max="2030" value="<?php echo set_value('release_year'); ?>" required>
                                        <?php echo form_error('release_year', '<div class="text-danger small mt-1">', '</div>'); ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="duration" class="form-label">Duration (minutes) *</label>
                                        <input type="number" class="form-control" id="duration" name="duration" 
                                            min="1" value="<?php echo set_value('duration'); ?>" required>
                                        <?php echo form_error('duration', '<div class="text-danger small mt-1">', '</div>'); ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="director" class="form-label">Director *</label>
                                        <input type="text" class="form-control" id="director" name="director" 
                                            value="<?php echo set_value('director'); ?>" required>
                                        <?php echo form_error('director', '<div class="text-danger small mt-1">', '</div>'); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="cast" class="form-label">Cast</label>
                                <input type="text" class="form-control" id="cast" name="cast" 
                                    value="<?php echo set_value('cast'); ?>" 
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
                                            Upload thumbnail image (JPG, PNG, GIF - Max 2MB)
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
                                            Upload video file (MP4, MOV - Max 500MB)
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
                                            value="<?php echo set_value('thumbnail'); ?>" 
                                            placeholder="https://example.com/image.jpg">
                                        <div class="form-text">Use if you don't want to upload file</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="video_url" class="form-label">Video URL (Optional)</label>
                                        <input type="url" class="form-control" id="video_url" name="video_url" 
                                            value="<?php echo set_value('video_url'); ?>" 
                                            placeholder="https://example.com/video.mp4">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="featured" name="featured" value="1"
                                        <?php echo set_checkbox('featured', '1'); ?>>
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
                                    <i class="fas fa-save me-1"></i> Add Film
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Preview Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-eye me-2"></i> Preview
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div id="thumbnail-preview" class="text-center">
                                    <img src="https://via.placeholder.com/300x450/000000/FFFFFF?text=Thumbnail+Preview" 
                                         alt="Thumbnail Preview" class="img-fluid rounded" 
                                         style="max-height: 300px;">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h4 id="title-preview">Film Title</h4>
                                <p id="genre-preview" class="text-muted">Genre • Year • Duration</p>
                                <p id="description-preview" class="mb-3">Film description will appear here...</p>
                                <p><strong>Director:</strong> <span id="director-preview">-</span></p>
                                <p><strong>Cast:</strong> <span id="cast-preview">-</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Live preview functionality
        document.getElementById('title').addEventListener('input', function() {
            document.getElementById('title-preview').textContent = this.value || 'Film Title';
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
            document.getElementById('description-preview').textContent = this.value || 'Film description will appear here...';
        });

        document.getElementById('director').addEventListener('input', function() {
            document.getElementById('director-preview').textContent = this.value || '-';
        });

        document.getElementById('cast').addEventListener('input', function() {
            document.getElementById('cast-preview').textContent = this.value || '-';
        });

        document.getElementById('thumbnail').addEventListener('input', function() {
            const preview = document.getElementById('thumbnail-preview');
            if (this.value) {
                preview.innerHTML = `<img src="${this.value}" alt="Thumbnail Preview" class="img-fluid rounded" style="max-height: 300px;">`;
            } else {
                preview.innerHTML = `<img src="https://via.placeholder.com/300x450/000000/FFFFFF?text=Thumbnail+Preview" alt="Thumbnail Preview" class="img-fluid rounded" style="max-height: 300px;">`;
            }
        });

        function updateGenrePreview() {
            const genre = document.getElementById('genre').value || 'Genre';
            const year = document.getElementById('release_year').value || 'Year';
            const duration = document.getElementById('duration').value;
            
            let durationText = 'Duration';
            if (duration) {
                const hours = Math.floor(duration / 60);
                const minutes = duration % 60;
                durationText = `${hours}h ${minutes}m`;
            }
            
            document.getElementById('genre-preview').textContent = `${genre} • ${year} • ${durationText}`;
        }
        // Live preview functionality for file uploads
    document.getElementById('thumbnail_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('thumbnail-preview').innerHTML = 
                    `<img src="${e.target.result}" class="thumbnail-preview" alt="Thumbnail Preview">`;
            }
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('video_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('video-preview').innerHTML = `
                    <video controls class="video-preview">
                        <source src="${e.target.result}" type="video/mp4">
                        Your browser does not support video preview.
                    </video>
                    <div class="upload-status">Video selected: ${file.name}</div>
                `;
            }
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>