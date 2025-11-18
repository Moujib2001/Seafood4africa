document.addEventListener('DOMContentLoaded', function() {
    const data = [
        { percentage: 17, color: '#19458b', label: '{{ __("messages.ex1") }}' },
        { percentage: 6, color: '#008f68', label: '{{ __("messages.ex2") }}' },
        { percentage: 4, color: '#7d539d', label: '{{ __("messages.ex3") }}' },
        { percentage: 8, color: '#8cb3dc', label: '{{ __("messages.ex4") }}' },
        { percentage: 14, color: '#58c0ef', label: '{{ __("messages.ex5") }}' },
        { percentage: 12, color: '#0e8296', label: '{{ __("messages.ex6") }}' },
        { percentage: 4, color: '#537fc0', label: '{{ __("messages.ex7") }}' },
        { percentage: 10, color: '#6a84ac', label: '{{ __("messages.ex8") }}' },
        { percentage: 7, color: '#9c96c9', label: '{{ __("messages.ex9") }}' },
        { percentage: 10, color: '#364a9a', label: '{{ __("messages.ex10") }}' },
        { percentage: 8, color: '#8cb3dc', label: '{{ __("messages.ex11") }}' }
    ];
    
    const svg = document.getElementById('pieChart');
    const centerPercentage = document.querySelector('.percentage-value');
    const centerLabel = document.getElementById('centerLabel');
    const participantItems = document.querySelectorAll('.participant-item');
    
    let currentAngle = 0;
    const radius = 150;
    const centerX = 200;
    const centerY = 200;
    
    // Create pie chart segments
    data.forEach((item, index) => {
        const angle = (item.percentage / 100) * 360;
        const path = createSegment(centerX, centerY, radius, currentAngle, currentAngle + angle, item.color, index);
        svg.appendChild(path);
        currentAngle += angle;
    });
    
    function createSegment(cx, cy, r, startAngle, endAngle, color, index) {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        
        const start = polarToCartesian(cx, cy, r, endAngle);
        const end = polarToCartesian(cx, cy, r, startAngle);
        const largeArcFlag = endAngle - startAngle <= 180 ? '0' : '1';
        
        const d = [
            'M', cx, cy,
            'L', start.x, start.y,
            'A', r, r, 0, largeArcFlag, 0, end.x, end.y,
            'Z'
        ].join(' ');
        
        path.setAttribute('d', d);
        path.setAttribute('fill', color);
        path.setAttribute('stroke', 'white');
        path.setAttribute('stroke-width', '2');
        path.setAttribute('data-index', index);
        path.style.cursor = 'pointer';
        path.style.transition = 'all 0.3s ease';
        path.style.transformOrigin = `${cx}px ${cy}px`;
        
        // Hover effect on segment
        path.addEventListener('mouseenter', function() {
            this.style.opacity = '0.8';
            this.style.transform = 'scale(1.05)';
            highlightItem(index);
        });
        
        path.addEventListener('mouseleave', function() {
            this.style.opacity = '1';
            this.style.transform = 'scale(1)';
            resetHighlight();
        });
        
        path.addEventListener('click', function() {
            highlightItem(index);
        });
        
        return path;
    }
    
    function polarToCartesian(cx, cy, r, angle) {
        const angleInRadians = (angle - 90) * Math.PI / 180;
        return {
            x: cx + (r * Math.cos(angleInRadians)),
            y: cy + (r * Math.sin(angleInRadians))
        };
    }
    
    function highlightItem(index) {
        participantItems.forEach((item, i) => {
            if (i === index) {
                item.classList.add('active');
                centerPercentage.textContent = data[index].percentage;
                centerLabel.textContent = data[index].label;
            } else {
                item.classList.remove('active');
            }
        });
    }
    
    function resetHighlight() {
        participantItems.forEach(item => item.classList.remove('active'));
        centerPercentage.textContent = '100';
        centerLabel.textContent = 'Participants';
    }
    
    // Add click events to list items
    participantItems.forEach((item, index) => {
        item.addEventListener('click', function() {
            highlightItem(index);
            
            // Highlight corresponding pie segment
            const segments = svg.querySelectorAll('path');
            segments.forEach((seg, i) => {
                if (i === index) {
                    seg.style.opacity = '0.8';
                    seg.style.transform = 'scale(1.05)';
                } else {
                    seg.style.opacity = '1';
                    seg.style.transform = 'scale(1)';
                }
            });
        });
    });
});


// Optional: Add hover effect to main image
document.addEventListener('DOMContentLoaded', function() {
    const imageWrapper = document.querySelector('.image-wrapper');
    if (imageWrapper) {
        imageWrapper.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 20px 50px rgba(0,0,0,0.2)';
        });
        
        imageWrapper.addEventListener('mouseleave', function() {
            this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
        });
    }
});

// hero_video

document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('heroVideo');
    const toggleBtn = document.getElementById('videoToggle');
    const playIcon = document.getElementById('playIcon');
    const pauseIcon = document.getElementById('pauseIcon');
    
    // Video Control Toggle
    if (toggleBtn && video) {
        toggleBtn.addEventListener('click', function() {
            if (video.paused) {
                video.play();
                playIcon.style.display = 'none';
                pauseIcon.style.display = 'block';
            } else {
                video.pause();
                playIcon.style.display = 'block';
                pauseIcon.style.display = 'none';
            }
        });
    }
    
    // Smooth Scroll for Scroll Indicator
    const scrollIndicator = document.querySelector('.scroll-indicator');
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function() {
            window.scrollTo({
                top: window.innerHeight,
                behavior: 'smooth'
            });
        });
    }
    
    // Pause video when out of viewport (performance optimization)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting && video) {
                video.pause();
            } else if (entry.isIntersecting && video) {
                video.play();
            }
        });
    }, { threshold: 0.5 });
    
    if (video) {
        observer.observe(video);
    }
});
    const video = document.getElementById('heroVideo');
    const toggleBtn = document.getElementById('videoToggle');
    const playIcon = document.getElementById('playIcon');
    const pauseIcon = document.getElementById('pauseIcon');
    
    // Video Control Toggle
    if (toggleBtn && video) {
        toggleBtn.addEventListener('click', function() {
            if (video.paused) {
                video.play();
                playIcon.style.display = 'none';
                pauseIcon.style.display = 'block';
            } else {
                video.pause();
                playIcon.style.display = 'block';
                pauseIcon.style.display = 'none';
            }
        });
    }
    
    // Smooth Scroll for Scroll Indicator
    const scrollIndicator = document.querySelector('.scroll-indicator');
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function() {
            window.scrollTo({
                top: window.innerHeight,
                behavior: 'smooth'
            });
        });
    }
    
    // Pause video when out of viewport (performance optimization)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting && video) {
                video.pause();
            } else if (entry.isIntersecting && video) {
                video.play();
            }
        });
    }, { threshold: 0.5 });
    
    if (video) {
        observer.observe(video);
    }

    // Initialize Swiper
document.addEventListener('DOMContentLoaded', function() {
    const statsSwiper = new Swiper('.stats-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        speed: 800,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const statsSwiper = new Swiper('.stats-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoHeight: false,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        speed: 800,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 25,
            },
            992: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 30,
            },
            1400: {
                slidesPerView: 5,
                spaceBetween: 20,
            },
        },
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const videoCards = document.querySelectorAll('.service-style3');
    const videoModal = document.getElementById('videoModal');
    const modalVideo = document.getElementById('modalVideo');
    const modalClose = document.querySelector('.video-modal-close');
    const modalOverlay = document.querySelector('.video-modal-overlay');

    // Open video in modal
    videoCards.forEach(card => {
        card.addEventListener('click', function(e) {
            e.preventDefault();
            const video = this.querySelector('.service-video source');
            const videoSrc = video.getAttribute('src');
            
            // Set modal video source
            modalVideo.querySelector('source').setAttribute('src', videoSrc);
            modalVideo.load();
            
            // Show modal
            videoModal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Play video
            setTimeout(() => {
                modalVideo.play();
            }, 300);
        });
    });

    // Close modal function
    function closeModal() {
        modalVideo.pause();
        modalVideo.currentTime = 0;
        videoModal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Close button
    modalClose.addEventListener('click', closeModal);

    // Click overlay to close
    modalOverlay.addEventListener('click', closeModal);

    // ESC key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && videoModal.classList.contains('active')) {
            closeModal();
        }
    });
});

// Sponsors Slider Initialization
$(document).ready(function(){
    $('.sponsors-slider').slick({
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000,
        arrows: false,
        dots: true,
        pauseOnHover: true,
        infinite: true,
        responsive: [
            {
                breakpoint: 1400,
                settings: {
                    slidesToShow: 5
                }
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 4
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: 2
                }
            }
        ]
    });
});