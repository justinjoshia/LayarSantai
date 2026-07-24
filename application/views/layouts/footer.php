</main>

<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5 class="footer-brand">
                    <i class="fas fa-play-circle me-2"></i>LayarSantai
                </h5>
                <p class="footer-description">
                    Tonton gratis, di mana pun Anda suka. Cukup login untuk mulai streaming. Hiburan tanpa batas menanti!
                </p>
            </div>
            <div class="col-md-2">
                <h5 class="footer-title">Navigation</h5>
                <ul class="list-unstyled">
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('home'); ?>" class="footer-nav-link">
                            Home
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('home/wishlist'); ?>" class="footer-nav-link">
                            My Wishlist
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('browse'); ?>" class="footer-nav-link">
                            Browse Films
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('home/search'); ?>" class="footer-nav-link">
                            Search
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-2">
                <h5 class="footer-title">Genre</h5>
                <ul class="list-unstyled">
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('home/category/action'); ?>" class="footer-nav-link">
                            Action
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('home/category/comedy'); ?>" class="footer-nav-link">
                            Comedy
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('home/category/anime'); ?>" class="footer-nav-link">
                            Anime
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="<?php echo site_url('home/category/romance'); ?>" class="footer-nav-link">
                            Romance
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-2">
                <h5 class="footer-title">Legal</h5>
                <ul class="list-unstyled">
                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">
                            Terms of Use
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">
                            Privacy Policy
                        </a>
                    </li>
                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">
                            Cookie Policy
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-2">
                <h5 class="footer-title">Connect With Us</h5>
                <p class="footer-social-description">
                    Follow us on social media for the latest updates
                </p>
                <div class="social-links">
                    <a href="#" class="social-link" title="Facebook">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="social-link" title="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" title="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
                </div>
            </div>
        </div>
        
        <hr class="footer-divider">
        
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="copyright">
                        &copy; <?php echo date('Y'); ?> LayarSantai. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Base Styles */
.site-footer {
    background: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
    padding: 3rem 0 1rem;
    border-top: 1px solid var(--dark-gray);
    margin-top: 4rem;
    transition: all 0.3s ease;
}

[data-theme="light"] .site-footer {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-top: 1px solid var(--dark-gray);
}

/* Footer Brand */
.footer-brand {
    color: var(--primary);
    font-weight: 700;
    margin-bottom: 1rem;
    font-size: 1.25rem;
}

.footer-description {
    color: var(--gray);
    line-height: 1.6;
    margin-bottom: 0;
}

[data-theme="light"] .footer-description {
    color: #6c757d;
}

/* Footer Titles */
.footer-title {
    color: var(--light);
    font-weight: 600;
    margin-bottom: 1rem;
    font-size: 1rem;
}

[data-theme="light"] .footer-title {
    color: var(--light);
}

/* Footer Navigation */
.footer-nav-item {
    margin-bottom: 0.5rem;
}

.footer-nav-link {
    color: var(--gray);
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.footer-nav-link:hover {
    color: var(--primary);
    transform: translateX(5px);
}

[data-theme="light"] .footer-nav-link {
    color: #6c757d;
}

[data-theme="light"] .footer-nav-link:hover {
    color: var(--primary);
}

/* Social Links */
.social-links {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.social-link {
    color: var(--gray);
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
}

.social-link:hover {
    color: var(--primary);
    transform: translateY(-3px);
    background: rgba(67, 97, 217, 0.1);
}

[data-theme="light"] .social-link {
    color: #6c757d;
    background: rgba(0, 0, 0, 0.05);
}

[data-theme="light"] .social-link:hover {
    color: var(--primary);
    background: rgba(67, 97, 217, 0.1);
}

.footer-social-description {
    color: var(--gray);
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

[data-theme="light"] .footer-social-description {
    color: #6c757d;
}

/* Newsletter */
.newsletter-section {
    margin-top: 1.5rem;
}

.newsletter-title {
    color: var(--light);
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

[data-theme="light"] .newsletter-title {
    color: var(--light);
}

.newsletter-form {
    display: flex;
    gap: 0.5rem;
}

.newsletter-input {
    flex: 1;
    padding: 0.5rem;
    background: var(--dark-gray);
    border: 1px solid var(--dark-gray);
    border-radius: 4px;
    color: var(--light);
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.newsletter-input:focus {
    outline: none;
    border-color: var(--primary);
    background: var(--dark);
}

[data-theme="light"] .newsletter-input {
    background: white;
    border: 1px solid #ced4da;
    color: var(--light);
}

[data-theme="light"] .newsletter-input:focus {
    background: white;
    border-color: var(--primary);
}

.newsletter-btn {
    padding: 0.5rem 1rem;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    font-weight: 500;
}

.newsletter-btn:hover {
    background: #3651c4;
    transform: translateY(-1px);
}

/* Footer Divider */
.footer-divider {
    border-color: var(--dark-gray);
    margin: 2rem 0;
    opacity: 0.5;
}

[data-theme="light"] .footer-divider {
    border-color: #dee2e6;
}

/* Footer Bottom */
.footer-bottom {
    padding-top: 1rem;
}

.copyright {
    color: var(--gray);
    margin: 0;
    font-size: 0.9rem;
}

[data-theme="light"] .copyright {
    color: #6c757d;
}

.made-with-love {
    color: var(--gray);
    margin: 0;
    font-size: 0.9rem;
}

.heart-icon {
    color: #e50914;
    margin: 0 0.25rem;
}

[data-theme="light"] .made-with-love {
    color: #6c757d;
}

/* Responsive Design */
@media (max-width: 768px) {
    .site-footer {
        padding: 2rem 0 1rem;
        margin-top: 3rem;
    }
    
    .footer-title {
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }
    
    .social-links {
        justify-content: flex-start;
        margin-bottom: 1rem;
    }
    
    .newsletter-form {
        flex-direction: column;
    }
    
    .newsletter-btn {
        width: 100%;
    }
    
    .footer-bottom .text-md-end {
        text-align: left !important;
        margin-top: 1rem;
    }
}
</style>

<script>
// Footer interactions
document.addEventListener('DOMContentLoaded', function() {
    // Social media icons hover effects
    const socialLinks = document.querySelectorAll('.social-link');
    socialLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) scale(1.1)';
        });
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Newsletter button interaction
    const newsletterBtn = document.querySelector('.newsletter-btn');
    const newsletterInput = document.querySelector('.newsletter-input');
    
    if (newsletterBtn) {
        newsletterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (newsletterInput.value.trim() === '') {
                newsletterInput.focus();
                return;
            }
            
            // Simulate subscription
            const originalText = newsletterBtn.textContent;
            newsletterBtn.textContent = 'Subscribing...';
            newsletterBtn.disabled = true;
            
            setTimeout(() => {
                newsletterBtn.textContent = 'Subscribed!';
                newsletterBtn.style.background = '#28a745';
                newsletterInput.value = '';
                
                setTimeout(() => {
                    newsletterBtn.textContent = originalText;
                    newsletterBtn.style.background = '';
                    newsletterBtn.disabled = false;
                }, 2000);
            }, 1000);
        });
    }

    // Smooth scroll to top when clicking footer logo/brand
    const footerBrand = document.querySelector('.footer-brand');
    if (footerBrand) {
        footerBrand.style.cursor = 'pointer';
        footerBrand.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});
</script>

<script>
// Background Slideshow
document.addEventListener('DOMContentLoaded', function() {
    // Slideshow functionality
    const slides = document.querySelectorAll('.hero-slide');
    if (slides.length > 0) {
        let currentSlide = 0;
        
        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        
        function nextSlide() {
            showSlide(currentSlide + 1);
        }
        
        // Change slide every 5 seconds
        setInterval(nextSlide, 5000);
    }
    
    // Dropdown hover effects
    const moviesDropdown = document.getElementById('moviesDropdown');
    if (moviesDropdown) {
        const dropdownMenu = moviesDropdown.nextElementSibling;
        
        // Show dropdown on hover
        moviesDropdown.addEventListener('mouseenter', function() {
            const bsDropdown = new bootstrap.Dropdown(this);
            bsDropdown.show();
        });
        
        // Keep dropdown open when hovering over it
        dropdownMenu.addEventListener('mouseenter', function() {
            const bsDropdown = new bootstrap.Dropdown(moviesDropdown);
            bsDropdown.show();
        });
        
        // Hide dropdown when mouse leaves
        dropdownMenu.addEventListener('mouseleave', function() {
            const bsDropdown = bootstrap.Dropdown.getInstance(moviesDropdown);
            if (bsDropdown) {
                bsDropdown.hide();
            }
        });
    }

    // Dark/Light Mode Toggle
    const modeToggle = document.getElementById('modeToggle');
    const modeIcon = document.getElementById('modeIcon');
    const body = document.body;

    if (modeToggle && modeIcon) {
        // Check saved theme or default to dark
        const savedTheme = localStorage.getItem('theme') || 'dark';
        body.setAttribute('data-theme', savedTheme);
        updateModeIcon(savedTheme);

        // Toggle theme
        modeToggle.addEventListener('click', function() {
            const currentTheme = body.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            // Add flip animation to icon
            modeIcon.style.transform = 'rotate(360deg)';
            modeIcon.style.transition = 'transform 0.5s ease';
            
            setTimeout(() => {
                body.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateModeIcon(newTheme);
                modeIcon.style.transform = 'rotate(0deg)';
            }, 250);
        });

        function updateModeIcon(theme) {
            if (theme === 'light') {
                modeIcon.className = 'fas fa-sun';
                modeToggle.title = 'Switch to Dark Mode';
            } else {
                modeIcon.className = 'fas fa-moon';
                modeToggle.title = 'Switch to Light Mode';
            }
        }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
