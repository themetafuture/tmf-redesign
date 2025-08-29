/**
 * The Meta Future WordPress Theme JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Header scroll behavior (commented out - using simple sticky header like Next.js)
    // initHeaderScrollBehavior();

    // Hero Slider Functionality
    initHeroSlider();

    // Mobile menu functionality
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuClose = document.getElementById('mobile-menu-close');

    function closeMobileMenu() {
        mobileMenuOverlay.classList.add('opacity-0', 'invisible');
        mobileMenu.style.transform = 'translateX(-100%)';
        mobileMenuOverlay.style.opacity = '0';
        mobileMenuOverlay.style.visibility = 'hidden';
    }

    function openMobileMenu() {
        mobileMenuOverlay.classList.remove('opacity-0', 'invisible');
        mobileMenu.style.transform = 'translateX(0)';
        mobileMenuOverlay.style.opacity = '1';
        mobileMenuOverlay.style.visibility = 'visible';
        mobileMenuOverlay.style.display = 'block';
    }

    if (mobileMenuButton && mobileMenuOverlay && mobileMenu) {
        // Open menu button
        mobileMenuButton.addEventListener('click', function() {
            console.log('Mobile menu button clicked'); // Debug log
            
            // Toggle visibility
            const isVisible = !mobileMenuOverlay.classList.contains('opacity-0');
            
            if (isVisible) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        // Close button
        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', function() {
                console.log('Mobile menu close button clicked');
                closeMobileMenu();
            });
        }

        // Click outside to close
        mobileMenuOverlay.addEventListener('click', function(e) {
            if (e.target === mobileMenuOverlay) {
                console.log('Clicked outside mobile menu');
                closeMobileMenu();
            }
        });

        // Prevent menu from closing when clicking inside the menu
        mobileMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Auto-close menu when resizing to desktop size
        window.addEventListener('resize', function() {
            // Check if screen is desktop size (1024px and above - matching Tailwind's lg breakpoint)
            if (window.innerWidth >= 1024) {
                // Close mobile menu if it's open
                if (!mobileMenuOverlay.classList.contains('opacity-0')) {
                    console.log('Screen resized to desktop - closing mobile menu');
                    closeMobileMenu();
                }
            }
        });
    }

    // Newsletter subscription form
    const newsletterForm = document.querySelector('#newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'tmf_newsletter_subscription');
            formData.append('nonce', tmf_ajax.nonce);

            fetch(tmf_ajax.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.data, 'success');
                    newsletterForm.reset();
                } else {
                    showMessage(data.data, 'error');
                }
            })
            .catch(error => {
                showMessage('An error occurred. Please try again.', 'error');
            });
        });
    }

    // Contact form
    const contactForm = document.querySelector('#contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'tmf_contact_form');
            formData.append('nonce', tmf_ajax.nonce);

            fetch(tmf_ajax.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.data, 'success');
                    contactForm.reset();
                } else {
                    showMessage(data.data, 'error');
                }
            })
            .catch(error => {
                showMessage('An error occurred. Please try again.', 'error');
            });
        });
    }

    // Show message function
    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `fixed top-4 right-4 p-4 rounded-md z-50 ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        messageDiv.textContent = message;
        
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Loading animation
    const loadingElements = document.querySelectorAll('.loading');
    if (loadingElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('loaded');
                }
            });
        });

        loadingElements.forEach(el => {
            observer.observe(el);
        });
    }
});

// Global function for Get Started popup (called from header)
function openGetStartedPopup() {
    // Create a simple modal for the get started form
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
    modal.innerHTML = `
        <div class="bg-white rounded-lg max-w-md w-full p-6 relative">
            <button onclick="this.closest('.fixed').remove()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Get Started Today</h3>
            <p class="text-gray-600 mb-6">Ready to transform your digital presence? Let's discuss your project.</p>
            <form id="get-started-form">
                <div class="space-y-4">
                    <input type="text" name="name" placeholder="Your Name" required class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <input type="email" name="email" placeholder="Your Email" required class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <input type="text" name="company" placeholder="Company (Optional)" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <textarea name="message" placeholder="Tell us about your project" rows="3" required class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-medium py-3 px-6 rounded-md transition-all duration-300">
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Handle form submission
    const form = modal.querySelector('#get-started-form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'tmf_contact_form');
        formData.append('nonce', tmf_ajax.nonce);

        fetch(tmf_ajax.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                modal.remove();
                showMessage(data.data, 'success');
            } else {
                showMessage(data.data, 'error');
            }
        })
        .catch(error => {
            showMessage('An error occurred. Please try again.', 'error');
        });
    });
    
    // Close on outside click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.remove();
        }
    });
}

// Show message function (global)
function showMessage(message, type) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `fixed top-4 right-4 p-4 rounded-md z-50 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    messageDiv.textContent = message;
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

// Header Scroll Behavior
function initHeaderScrollBehavior() {
    const header = document.getElementById('header');
    if (!header) return;
    
    let lastScrollY = window.scrollY;
    let isHeaderVisible = false;
    
    function updateHeaderVisibility() {
        const currentScrollY = window.scrollY;
        
        // Show header when scrolling down (not on initial page load)
        if (currentScrollY > 100) { // Show after scrolling 100px
            if (!isHeaderVisible) {
                header.classList.remove('-translate-y-full');
                header.classList.add('translate-y-0');
                isHeaderVisible = true;
            }
        } else {
            // Hide header when near top
            if (isHeaderVisible) {
                header.classList.remove('translate-y-0');
                header.classList.add('-translate-y-full');
                isHeaderVisible = false;
            }
        }
        
        lastScrollY = currentScrollY;
    }
    
    // Throttle scroll events for better performance
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        if (!scrollTimeout) {
            scrollTimeout = setTimeout(function() {
                updateHeaderVisibility();
                scrollTimeout = null;
            }, 10);
        }
    });
    
    // Initial check
    updateHeaderVisibility();
}

// Hero Slider Functionality
function initHeroSlider() {
    const heroSlider = document.getElementById('hero-slider');
    if (!heroSlider) return;

    const slides = heroSlider.querySelectorAll('.hero-slide');
    const navButtons = heroSlider.querySelectorAll('.banner-nav-button');
    let currentSlide = 0;
    let autoPlayInterval;
    let isAutoPlaying = true;

    // Initialize slider
    if (slides.length === 0) return;

    // Show first slide
    showSlide(0);

    // Auto-play functionality
    function startAutoPlay() {
        if (!isAutoPlaying) return;
        
        autoPlayInterval = setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }, 6000); // 6 seconds
    }

    function stopAutoPlay() {
        if (autoPlayInterval) {
            clearInterval(autoPlayInterval);
        }
    }

    // Show specific slide
    function showSlide(index) {
        // Validate index
        if (index < 0 || index >= slides.length) return;

        // Hide all slides
        slides.forEach(slide => {
            slide.style.display = 'none';
            slide.classList.remove('active');
        });

        // Show target slide with fade effect
        const targetSlide = slides[index];
        targetSlide.style.display = 'grid';
        
        // Force reflow for animation
        targetSlide.offsetHeight;
        
        // Add active class for animations
        setTimeout(() => {
            targetSlide.classList.add('active');
        }, 50);

        // Update navigation buttons
        navButtons.forEach((button, btnIndex) => {
            button.classList.remove('bg-gradient-to-r', 'from-purple-600', 'to-blue-600', 'w-8');
            button.classList.add('bg-gray-300');
            
            if (btnIndex === index) {
                button.classList.remove('bg-gray-300');
                button.classList.add('bg-gradient-to-r', 'from-purple-600', 'to-blue-600', 'w-8');
            }
        });

        // Update floating number
        const floatingNumber = targetSlide.querySelector('.floating-number');
        if (floatingNumber) {
            floatingNumber.textContent = index + 1;
        }

        currentSlide = index;

        // Re-initialize Lucide icons for new content
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    // Navigation button handlers
    navButtons.forEach((button, index) => {
        button.addEventListener('click', () => {
            // Pause auto-play temporarily when user interacts
            stopAutoPlay();
            showSlide(index);
            
            // Resume auto-play after a delay
            setTimeout(() => {
                if (isAutoPlaying) {
                    startAutoPlay();
                }
            }, 3000);
        });
    });

    // Pause auto-play on hover
    heroSlider.addEventListener('mouseenter', () => {
        stopAutoPlay();
    });

    // Resume auto-play when mouse leaves
    heroSlider.addEventListener('mouseleave', () => {
        if (isAutoPlaying) {
            startAutoPlay();
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            stopAutoPlay();
            currentSlide = currentSlide > 0 ? currentSlide - 1 : slides.length - 1;
            showSlide(currentSlide);
            setTimeout(() => {
                if (isAutoPlaying) startAutoPlay();
            }, 3000);
        } else if (e.key === 'ArrowRight') {
            stopAutoPlay();
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
            setTimeout(() => {
                if (isAutoPlaying) startAutoPlay();
            }, 3000);
        }
    });

    // Start auto-play
    startAutoPlay();

    // Expose control functions globally for debugging
    window.heroSlider = {
        next: () => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        },
        prev: () => {
            currentSlide = currentSlide > 0 ? currentSlide - 1 : slides.length - 1;
            showSlide(currentSlide);
        },
        goto: (index) => showSlide(index),
        toggleAutoPlay: () => {
            isAutoPlaying = !isAutoPlaying;
            if (isAutoPlaying) {
                startAutoPlay();
            } else {
                stopAutoPlay();
            }
        }
    };
}