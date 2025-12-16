@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section - Professional & Interactive with Blur Effect -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden" id="hero-section">
    <!-- Background Image Container dengan Blur -->
    <div class="absolute inset-0 slider-container">
        @php
            // Daftar gambar statis untuk slider
            $staticSliderImages = [
                'images/gambar1.jpg',
                'images/gambar2.jpg',
                'images/gambar3.jpg',
            ];
            
            // Filter hanya gambar yang ada
            $existingImages = collect($staticSliderImages)->filter(function($image) {
                return file_exists(public_path($image));
            });
        @endphp
        
        @if($existingImages->isNotEmpty())
            @foreach($existingImages as $index => $image)
                <div class="slider-image absolute inset-0 {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}">
                    <img src="{{ asset($image) }}" 
                         alt="Slide {{ $index + 1 }}" 
                         class="w-full h-full object-cover blur-background">
                </div>
            @endforeach
        @else
            <!-- Fallback gradient jika tidak ada gambar -->
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-600">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, #ffffff 1px, transparent 0); background-size: 50px 50px;"></div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Dark Overlay - Gradient yang lebih smooth -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/50 to-black/60 z-10"></div>
    
    <!-- Vignette Effect untuk fokus ke center -->
    <div class="absolute inset-0 bg-gradient-radial from-transparent via-black/20 to-black/50 z-10"></div>
    
    <!-- Animated Particles -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-20">
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white rounded-full opacity-60 animate-pulse-slow"></div>
        <div class="absolute top-1/3 right-1/4 w-3 h-3 bg-emerald-200 rounded-full opacity-50 animate-pulse-slow animation-delay-1000"></div>
        <div class="absolute bottom-1/4 left-1/3 w-2 h-2 bg-teal-200 rounded-full opacity-60 animate-pulse-slow animation-delay-2000"></div>
        <div class="absolute top-1/2 right-1/3 w-2 h-2 bg-white rounded-full opacity-40 animate-pulse-slow animation-delay-3000"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-20">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full filter blur-3xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-72 h-72 bg-emerald-200/20 rounded-full filter blur-3xl animate-float animation-delay-3000"></div>
    </div>
    
    <!-- Content (tetap sama) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-30 text-center">
        <div class="max-w-5xl mx-auto py-16">
            <!-- Badge dengan backdrop blur -->
            <div class="inline-block mb-6 animate-slide-up" style="animation-delay: 0s;">
                <span class="bg-white/30 backdrop-blur-lg text-white px-6 py-3 rounded-full text-sm font-bold border-2 border-white/50 shadow-2xl">
                    ✨ Solusi Cat Berkualitas Tinggi
                </span>
            </div>
            
            <!-- Main Title dengan text shadow kuat -->
            <h1 class="text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-extrabold mb-6 leading-tight">
                <span class="inline-block animate-slide-up" style="animation-delay: 0.1s;">
                    <span class="text-white" style="text-shadow: 0 4px 20px rgba(0,0,0,0.8), 0 2px 10px rgba(0,0,0,0.9), 0 0 40px rgba(0,0,0,0.6);">
                        {{ $storeInfo->name }}
                    </span>
                </span>
            </h1>
            
            <!-- Subtitle dengan background semi transparan -->
            <div class="inline-block mb-10 animate-slide-up bg-black/40 backdrop-blur-md px-8 py-4 rounded-2xl" style="animation-delay: 0.2s;">
                <p class="text-xl md:text-2xl lg:text-3xl text-white leading-relaxed font-medium" style="text-shadow: 0 2px 10px rgba(0,0,0,0.8);">
                    {{ $storeInfo->description ?? 'Solusi cat berkualitas tinggi untuk kebutuhan rumah dan industri Anda' }}
                </p>
            </div>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-slide-up mb-12" style="animation-delay: 0.3s;">
                <a href="{{ route('products.index') }}" class="group relative bg-white text-emerald-600 px-10 py-4 rounded-xl text-lg font-bold hover:bg-emerald-50 transition-all shadow-2xl hover:shadow-white/50 transform hover:-translate-y-2 hover:scale-105 flex items-center justify-center space-x-2 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-teal-600 opacity-0 group-hover:opacity-10 transition-opacity"></span>
                    <span class="relative z-10 flex items-center space-x-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span>Lihat Katalog</span>
                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </a>
                <a href="{{ route('store.index') }}" class="bg-white/20 backdrop-blur-lg border-3 border-white text-white px-10 py-4 rounded-xl text-lg font-bold hover:bg-white/30 hover:border-white transition-all shadow-xl hover:shadow-2xl transform hover:-translate-y-2 hover:scale-105">
                    Tentang Kami
                </a>
            </div>
            
            <!-- Stats Section -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 animate-slide-up max-w-4xl mx-auto" style="animation-delay: 0.4s;">
                <div class="bg-white/20 backdrop-blur-lg rounded-xl p-5 md:p-6 border-2 border-white/30 hover:bg-white/30 hover:border-white/50 hover:scale-105 transition-all duration-300 shadow-2xl">
                    <div class="text-3xl md:text-4xl font-bold text-white mb-2 counter-number" data-count="{{ $products->count() }}" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">0</div>
                    <div class="text-white text-sm font-bold" style="text-shadow: 0 1px 5px rgba(0,0,0,0.5);">Produk</div>
                </div>
                <div class="bg-white/20 backdrop-blur-lg rounded-xl p-5 md:p-6 border-2 border-white/30 hover:bg-white/30 hover:border-white/50 hover:scale-105 transition-all duration-300 shadow-2xl">
                    <div class="text-3xl md:text-4xl font-bold text-white mb-2 counter-number" data-count="{{ $categories->count() }}" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">0</div>
                    <div class="text-white text-sm font-bold" style="text-shadow: 0 1px 5px rgba(0,0,0,0.5);">Kategori</div>
                </div>
                <div class="bg-white/20 backdrop-blur-lg rounded-xl p-5 md:p-6 border-2 border-white/30 hover:bg-white/30 hover:border-white/50 hover:scale-105 transition-all duration-300 shadow-2xl">
                    <div class="text-3xl md:text-4xl font-bold text-white mb-2" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">100%</div>
                    <div class="text-white text-sm font-bold" style="text-shadow: 0 1px 5px rgba(0,0,0,0.5);">Kualitas</div>
                </div>
                <div class="bg-white/20 backdrop-blur-lg rounded-xl p-5 md:p-6 border-2 border-white/30 hover:bg-white/30 hover:border-white/50 hover:scale-105 transition-all duration-300 shadow-2xl">
                    <div class="text-3xl md:text-4xl font-bold text-white mb-2" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">24/7</div>
                    <div class="text-white text-sm font-bold" style="text-shadow: 0 1px 5px rgba(0,0,0,0.5);">Support</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce-slow z-30">
        <div class="flex flex-col items-center space-y-2 cursor-pointer" onclick="document.getElementById('features').scrollIntoView({behavior: 'smooth'})">
            <span class="text-white text-sm font-medium">Scroll</span>
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>
    
    <!-- Slider Navigation Dots -->
    @if($existingImages->isNotEmpty() && $existingImages->count() > 1)
    <div class="absolute bottom-24 left-1/2 transform -translate-x-1/2 flex space-x-3 z-30">
        @foreach($existingImages as $index => $image)
            <button class="slider-dot w-3 h-3 rounded-full bg-white/30 hover:bg-white/60 transition-all {{ $index === 0 ? 'active bg-white' : '' }}" data-index="{{ $index }}"></button>
        @endforeach
    </div>
    @endif
</section>

<style>
/* Slider Styles dengan Blur Effect */
.slider-image {
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
    z-index: 1;
}

.slider-image.active {
    opacity: 1;
    z-index: 2;
}

/* Efek Blur untuk gambar background - Blur Ringan */
.blur-background {
    filter: blur(3px);
    transform: scale(1.05);
}

.slider-dot {
    cursor: pointer;
    transition: all 0.3s ease;
}

.slider-dot.active {
    width: 2rem;
    background: white;
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
}

.slider-dot:hover {
    transform: scale(1.3);
}

/* Radial Gradient Vignette */
.bg-gradient-radial {
    background: radial-gradient(circle, var(--tw-gradient-stops));
}

/* Animations */
@keyframes float {
    0%, 100% {
        transform: translateY(0px) translateX(0px);
    }
    50% {
        transform: translateY(-20px) translateX(10px);
    }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animation-delay-3000 {
    animation-delay: 3s;
}

@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slide-up 0.8s ease-out forwards;
    opacity: 0;
}

@keyframes bounce-slow {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-8px);
    }
}

.animate-bounce-slow {
    animation: bounce-slow 2s infinite;
}

@keyframes pulse-slow {
    0%, 100% {
        opacity: 0.4;
        transform: scale(1);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.2);
    }
}

.animate-pulse-slow {
    animation: pulse-slow 3s ease-in-out infinite;
}

.animation-delay-1000 {
    animation-delay: 1s;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}

/* Additional Animations for Features Section */
@keyframes pulse-orb {
    0%, 100% {
        opacity: 0.3;
        transform: scale(1);
    }
    50% {
        opacity: 0.5;
        transform: scale(1.1);
    }
}

.animate-pulse-orb {
    animation: pulse-orb 8s ease-in-out infinite;
}

@keyframes ping-slow {
    0% {
        transform: scale(1);
        opacity: 0.8;
    }
    50% {
        transform: scale(1.15);
        opacity: 0.4;
    }
    100% {
        transform: scale(1);
        opacity: 0.8;
    }
}

.animate-ping-slow {
    animation: ping-slow 3s cubic-bezier(0, 0, 0.2, 1) infinite;
}

@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}

/* Intersection Observer Support */
.feature-card {
    will-change: transform, opacity;
}

.feature-card:hover {
    z-index: 10;
}

@keyframes pulse-slow {
    0%, 100% {
        opacity: 0.3;
        transform: scale(1);
    }
    50% {
        opacity: 0.5;
        transform: scale(1.05);
    }
}

.animate-pulse-slow {
    animation: pulse-slow 8s ease-in-out infinite;
}

/* NEW: Enhanced Animations */
@keyframes float-diagonal {
    0%, 100% {
        transform: translate(0, 0);
    }
    25% {
        transform: translate(20px, -20px);
    }
    50% {
        transform: translate(0, -40px);
    }
    75% {
        transform: translate(-20px, -20px);
    }
}

-ping-slow {
    animation: ping-slow 3s cubic-bezier(0, 0, 0.2, 1) infinite;
}

@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}

/* Feature Card Enhancements */
.feature-card {
    will-change: transform, opacity;
}

.feature-card:hover {
    z-index: 10;
}

/* NEW: Card Tilt Effect on Mouse Move */
.feature-card {
    transform-style: preserve-3d;
    transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
}

/* NEW: Gradient Animation on Hover */
@keyframes gradient-shift {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.feature-card:hover {
    animation: none;
}

/* NEW: Icon Rotation on Hover Enhancement */
.feature-card:hover .icon-container {
    transform: rotateY(180deg) scale(1.1);
    transition: transform 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

/* NEW: Smooth Shadow Transition */
.feature-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: inherit;
    opacity: 0;
    transition: opacity 0.5s ease;
    box-shadow: 0 20px 60px rgba(16, 185, 129, 0.3);
    z-index: -1;
}

.feature-card:hover::after {
    opacity: 1;
}

/* NEW: Glassmorphism Effect */
.glass-badge {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .floating-particle {
        width: 3px;
        height: 3px;
    }
    
    .feature-card {
        transform: none !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ==========================================
    // COUNTER ANIMATION - FIX: Panggil fungsi counter
    // ==========================================
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 60;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 16);
    }
    
    // Jalankan counter dengan Intersection Observer
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counterElements = entry.target.querySelectorAll('.counter-number');
                counterElements.forEach(element => {
                    const target = parseInt(element.getAttribute('data-count'));
                    if (!isNaN(target) && element.textContent === '0') {
                        animateCounter(element, target);
                    }
                });
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    // Observe stats section
    const statsSection = document.querySelector('.grid.grid-cols-2.md\\:grid-cols-4');
    if (statsSection) {
        statsObserver.observe(statsSection);
    }
    
    // ==========================================
    // IMAGE SLIDER - Hero Section
    // ==========================================
    const sliderImages = document.querySelectorAll('.slider-image');
    const sliderDots = document.querySelectorAll('.slider-dot');
    let currentSlide = 0;
    let sliderInterval;

    function showSlide(index) {
        sliderImages.forEach((img, i) => {
            img.classList.remove('active');
            if (i === index) {
                img.classList.add('active');
            }
        });
        
        sliderDots.forEach((dot, i) => {
            dot.classList.remove('active');
            if (i === index) {
                dot.classList.add('active');
            }
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % sliderImages.length;
        showSlide(currentSlide);
    }

    // Auto slide every 5 seconds
    if (sliderImages.length > 1) {
        sliderInterval = setInterval(nextSlide, 5000);
    }

    // Manual slide control via dots
    sliderDots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
            // Reset interval
            clearInterval(sliderInterval);
            sliderInterval = setInterval(nextSlide, 5000);
        });
    });
    
    // ==========================================
    // FEATURE CARDS - Ripple & 3D Effects
    // ==========================================
    const featureCards = document.querySelectorAll('.feature-card');
    
    featureCards.forEach(card => {
        // Ripple Effect on Click
        card.addEventListener('click', function(e) {
            const rippleContainer = this.querySelector('.ripple-container');
            if (!rippleContainer) return;
            
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const ripple = document.createElement('div');
            ripple.className = 'ripple';
            ripple.style.cssText = `
                position: absolute;
                left: ${x}px;
                top: ${y}px;
                width: 10px;
                height: 10px;
                background: rgba(16, 185, 129, 0.5);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple-effect 0.6s ease-out;
                pointer-events: none;
            `;
            
            rippleContainer.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
        
        // 3D Tilt Effect on Mouse Move
        card.addEventListener('mousemove', function(e) {
            if (window.innerWidth < 768) return; // Disable on mobile
            
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-12px) scale(1.02)`;
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
    
    // ==========================================
    // INTERSECTION OBSERVER - Fade-in Animations
    // ==========================================
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all feature cards
    featureCards.forEach(card => {
        observer.observe(card);
    });
    
    // ==========================================
    // DYNAMIC PARTICLES
    // ==========================================
    function createParticle() {
        const particleContainer = document.querySelector('.particle-container');
        if (!particleContainer) return;
        
        const particle = document.createElement('div');
        particle.className = 'floating-particle';
        particle.style.cssText = `
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(16, 185, 129, 0.4);
            border-radius: 50%;
            pointer-events: none;
            left: ${Math.random() * 100}%;
            animation: float-up ${8 + Math.random() * 4}s linear forwards;
            animation-delay: ${Math.random() * 2}s;
        `;
        
        particleContainer.appendChild(particle);
        
        setTimeout(() => {
            particle.remove();
        }, 12000);
    }
    
    // Generate particles periodically
    setInterval(createParticle, 2000);
    
    // Initial particles
    for (let i = 0; i < 5; i++) {
        setTimeout(createParticle, i * 400);
    }
    
    // ==========================================
    // PARALLAX EFFECT for Orbs
    // ==========================================
    let scrollPos = 0;
    window.addEventListener('scroll', function() {
        const featuresSection = document.getElementById('features');
        if (!featuresSection) return;
        
        const rect = featuresSection.getBoundingClientRect();
        
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            scrollPos = window.pageYOffset;
            const orbs = featuresSection.querySelectorAll('.absolute.rounded-full');
            
            orbs.forEach((orb, index) => {
                const speed = 0.5 + (index * 0.1);
                const yPos = -(scrollPos * speed);
                orb.style.transform = `translateY(${yPos}px)`;
            });
        }
    });
    
    // ==========================================
    // ENHANCED HOVER EFFECTS
    // ==========================================
    featureCards.forEach((card, index) => {
        // Add gradient animation on hover
        card.addEventListener('mouseenter', function() {
            this.style.backgroundSize = '200% 200%';
            this.style.animation = 'gradient-shift 3s ease infinite';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.animation = '';
        });
        
        // Staggered animation on scroll
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('animate-fade-in-up');
                    }, index * 100);
                    cardObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        cardObserver.observe(card);
    });
    
    // ==========================================
    // SPARKLE EFFECT on Icon Hover
    // ==========================================
    const iconContainers = document.querySelectorAll('.feature-card .relative.mb-6 > div:first-child');
    
    iconContainers.forEach(icon => {
        icon.addEventListener('mouseenter', function() {
            createSparkles(this);
        });
    });
    
    function createSparkles(element) {
        for (let i = 0; i < 3; i++) {
            setTimeout(() => {
                const sparkle = document.createElement('div');
                sparkle.className = 'absolute sparkle-particle';
                sparkle.style.cssText = `
                    width: 4px;
                    height: 4px;
                    background: white;
                    border-radius: 50%;
                    pointer-events: none;
                    animation: sparkle-burst 0.6s ease-out forwards;
                    left: 50%;
                    top: 50%;
                `;
                
                const angle = (Math.PI * 2 * i) / 3;
                
                element.style.position = 'relative';
                element.appendChild(sparkle);
                
                sparkle.style.setProperty('--tx', Math.cos(angle) * 30 + 'px');
                sparkle.style.setProperty('--ty', Math.sin(angle) * 30 + 'px');
                
                setTimeout(() => sparkle.remove(), 600);
            }, i * 100);
        }
    }
    
    // ==========================================
    // ADD DYNAMIC CSS ANIMATIONS
    // ==========================================
    const style = document.createElement('style');
    style.textContent = `
        @keyframes sparkle-burst {
            0% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 1;
            }
            100% {
                transform: translate(calc(-50% + var(--tx)), calc(-50% + var(--ty))) scale(0);
                opacity: 0;
            }
        }
        
        @keyframes ripple-effect {
            0% {
                transform: scale(0);
                opacity: 1;
            }
            100% {
                transform: scale(50);
                opacity: 0;
            }
        }
        
        @keyframes float-up {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(${Math.random() * 100 - 50}px);
                opacity: 0;
            }
        }
        
        @keyframes pulse-dot {
            0%, 100% {
                opacity: 0.4;
                transform: scale(1);
            }
            50% {
                opacity: 1;
                transform: scale(1.5);
            }
        }
        
        .animate-pulse-dot {
            animation: pulse-dot 2s ease-in-out infinite;
        }
        
        .animation-delay-500 {
            animation-delay: 0.5s;
        }
    `;
    document.head.appendChild(style);
    
    // ==========================================
    // SMOOTH REVEAL for Header
    // ==========================================
    const header = document.querySelector('#features .text-center.mb-16');
    if (header) {
        const headerObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    headerObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        headerObserver.observe(header);
    }
    
    // ==========================================
    // MAGNETIC EFFECT on Cards
    // ==========================================
    featureCards.forEach(card => {
        card.addEventListener('mousemove', function(e) {
            if (window.innerWidth < 768) return;
            
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            
            const icon = this.querySelector('.relative.mb-6 > div:first-child');
            if (icon) {
                const moveX = x * 0.1;
                const moveY = y * 0.1;
                icon.style.transform = `translate(${moveX}px, ${moveY}px) scale(1.1) rotate(6deg)`;
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.relative.mb-6 > div:first-child');
            if (icon) {
                icon.style.transform = '';
            }
        });
    });
    
    // ==========================================
    // PERFORMANCE OPTIMIZATION - Throttle Scroll
    // ==========================================
    let ticking = false;
    window.addEventListener('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(function() {
                // Scroll animations handled above
                ticking = false;
            });
            ticking = true;
        }
    });
    
    // ==========================================
    // SMOOTH SCROLL for Internal Links
    // ==========================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    console.log('✅ Home page JavaScript initialized successfully!');
});
</script>

<!-- Features Section - Enhanced Interactive Professional -->
<section id="features" class="py-20 bg-white relative overflow-hidden">
    <!-- Animated Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, #10b981 1px, transparent 0); background-size: 50px 50px;"></div>
    </div>
    
    <!-- Floating Gradient Orbs -->
    <div class="absolute top-20 left-10 w-96 h-96 bg-emerald-200/20 rounded-full filter blur-3xl animate-pulse-orb"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-teal-200/20 rounded-full filter blur-3xl animate-pulse-orb animation-delay-2000"></div>
    
    <!-- NEW: Additional Animated Orbs -->
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-cyan-200/15 rounded-full filter blur-3xl animate-float-diagonal"></div>
    <div class="absolute bottom-1/3 right-1/4 w-80 h-80 bg-emerald-300/10 rounded-full filter blur-3xl animate-float-diagonal animation-delay-3000"></div>
    
    <!-- NEW: Animated Particles Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="particle-container">
            <div class="floating-particle" style="left: 10%; animation-delay: 0s;"></div>
            <div class="floating-particle" style="left: 20%; animation-delay: 2s;"></div>
            <div class="floating-particle" style="left: 30%; animation-delay: 4s;"></div>
            <div class="floating-particle" style="left: 40%; animation-delay: 1s;"></div>
            <div class="floating-particle" style="left: 50%; animation-delay: 3s;"></div>
            <div class="floating-particle" style="left: 60%; animation-delay: 5s;"></div>
            <div class="floating-particle" style="left: 70%; animation-delay: 2.5s;"></div>
            <div class="floating-particle" style="left: 80%; animation-delay: 4.5s;"></div>
            <div class="floating-particle" style="left: 90%; animation-delay: 1.5s;"></div>
        </div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header dengan animasi -->
        <div class="text-center mb-16 opacity-0 animate-fade-in-up">
            <div class="inline-block mb-4">
                <span class="bg-emerald-100 text-emerald-700 px-5 py-2 rounded-full text-sm font-bold uppercase tracking-wider">
                    Keunggulan Kami
                </span>
            </div>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">
                <span class="bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 bg-clip-text text-transparent">
                    Mengapa Memilih Kami?
                </span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Kualitas terbaik, pelayanan prima, dan solusi lengkap untuk semua kebutuhan cat Anda
            </p>
        </div>
        
        <!-- Feature Cards dengan Hover Effects Enhanced -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1: Kualitas Premium -->
            <div class="feature-card group relative bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-8 border border-emerald-100 hover:border-emerald-300 transition-all duration-500 transform hover:-translate-y-3 hover:shadow-2xl opacity-0 animate-fade-in-up cursor-pointer overflow-hidden" style="animation-delay: 0.1s;" data-card="1">
                <!-- Shine Effect on Hover -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out"></div>
                
                <!-- NEW: Additional Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-400/0 to-teal-400/0 group-hover:from-emerald-400/10 group-hover:to-teal-400/10 transition-all duration-500 rounded-2xl"></div>
                
                <!-- NEW: Corner Accent -->
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-emerald-400/20 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <!-- Icon Container with Advanced Animation -->
                <div class="relative mb-6">
                    <div class="bg-gradient-to-br from-emerald-500 to-teal-500 w-20 h-20 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                        <svg class="w-10 h-10 text-white group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <!-- Decorative Ring -->
                    <div class="absolute inset-0 w-20 h-20 border-4 border-emerald-300/30 rounded-2xl animate-ping-slow"></div>
                    
                    <!-- NEW: Pulsing Dots Around Icon -->
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full animate-pulse-dot"></div>
                    <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-teal-500 rounded-full animate-pulse-dot animation-delay-500"></div>
                </div>
                
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-emerald-600 transition-colors duration-300">
                    Kualitas Premium
                </h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Produk cat berkualitas tinggi dengan standar internasional untuk hasil yang maksimal
                </p>
                
                <!-- Features List -->
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-100">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Standar Internasional</span>
                    </li>
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-200">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Hasil Maksimal</span>
                    </li>
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-300">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Tahan Lama</span>
                    </li>
                </ul>
                
                <!-- Hover Indicator -->
                <div class="mt-6 pt-6 border-t border-emerald-200 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <!-- NEW: Statistics Badge -->
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            Rating 4.9/5
                        </span>
                        <span class="text-xs font-semibold text-gray-500 bg-white px-3 py-1 rounded-full">Premium</span>
                    </div>
                </div>
                
                <!-- NEW: Ripple Effect Container -->
                <div class="ripple-container absolute inset-0 pointer-events-none"></div>
            </div>
            
            <!-- Card 2: Pelayanan Cepat -->
            <div class="feature-card group relative bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-8 border border-emerald-100 hover:border-emerald-300 transition-all duration-500 transform hover:-translate-y-3 hover:shadow-2xl opacity-0 animate-fade-in-up cursor-pointer overflow-hidden" style="animation-delay: 0.2s;" data-card="2">
                <!-- Shine Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out"></div>
                
                <!-- NEW: Additional Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-400/0 to-teal-400/0 group-hover:from-emerald-400/10 group-hover:to-teal-400/10 transition-all duration-500 rounded-2xl"></div>
                
                <!-- NEW: Corner Accent -->
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-teal-400/20 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <!-- Icon Container -->
                <div class="relative mb-6">
                    <div class="bg-gradient-to-br from-emerald-500 to-teal-500 w-20 h-20 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                        <svg class="w-10 h-10 text-white group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="absolute inset-0 w-20 h-20 border-4 border-emerald-300/30 rounded-2xl animate-ping-slow"></div>
                    
                    <!-- NEW: Pulsing Dots -->
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full animate-pulse-dot"></div>
                    <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-teal-500 rounded-full animate-pulse-dot animation-delay-500"></div>
                </div>
                
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-emerald-600 transition-colors duration-300">
                    Pelayanan Cepat
                </h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Tim profesional siap membantu Anda dengan respon cepat dan solusi tepat
                </p>
                
                <!-- Features List -->
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-100">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Respon Cepat 24/7</span>
                    </li>
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-200">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Tim Profesional</span>
                    </li>
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-300">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Solusi Tepat</span>
                    </li>
                </ul>
                
                <!-- Hover Indicator -->
                <div class="mt-6 pt-6 border-t border-emerald-200 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <!-- NEW: Statistics Badge -->
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Respon < 5 menit
                        </span>
                        <span class="text-xs font-semibold text-gray-500 bg-white px-3 py-1 rounded-full">24/7</span>
                    </div>
                </div>
                
                <!-- NEW: Ripple Effect Container -->
                <div class="ripple-container absolute inset-0 pointer-events-none"></div>
            </div>
            
            <!-- Card 3: Kepuasan Terjamin -->
            <div class="feature-card group relative bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-8 border border-emerald-100 hover:border-emerald-300 transition-all duration-500 transform hover:-translate-y-3 hover:shadow-2xl opacity-0 animate-fade-in-up cursor-pointer overflow-hidden" style="animation-delay: 0.3s;" data-card="3">
                <!-- Shine Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out"></div>
                
                <!-- NEW: Additional Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-400/0 to-teal-400/0 group-hover:from-emerald-400/10 group-hover:to-teal-400/10 transition-all duration-500 rounded-2xl"></div>
                
                <!-- NEW: Corner Accent -->
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-cyan-400/20 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <!-- Icon Container -->
                <div class="relative mb-6">
                    <div class="bg-gradient-to-br from-emerald-500 to-teal-500 w-20 h-20 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                        <svg class="w-10 h-10 text-white group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <div class="absolute inset-0 w-20 h-20 border-4 border-emerald-300/30 rounded-2xl animate-ping-slow"></div>
                    
                    <!-- NEW: Pulsing Dots -->
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full animate-pulse-dot"></div>
                    <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-teal-500 rounded-full animate-pulse-dot animation-delay-500"></div>
                </div>
                
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-emerald-600 transition-colors duration-300">
                    Kepuasan Terjamin
                </h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Komitmen kami adalah memberikan kepuasan maksimal untuk setiap pelanggan
                </p>
                
                <!-- Features List -->
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-100">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Garansi Produk</span>
                    </li>
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-200">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Konsultasi Gratis</span>
                    </li>
                    <li class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300 delay-300">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Layanan Purna Jual</span>
                    </li>
                </ul>
                
                <!-- Hover Indicator -->
                <div class="mt-6 pt-6 border-t border-emerald-200 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <!-- NEW: Statistics Badge -->
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                            </svg>
                            99% Kepuasan
                        </span>
                        <span class="text-xs font-semibold text-gray-500 bg-white px-3 py-1 rounded-full">Garansi</span>
                    </div>
                </div>
                
                <!-- NEW: Ripple Effect Container -->
                <div class="ripple-container absolute inset-0 pointer-events-none"></div>
            </div>
        </div>
    </div>
</section>

<!-- Sisanya tetap sama seperti kode asli... -->
<!-- Categories Section -->
@if($categories->count() > 0)
<section class="py-20 bg-gradient-to-b from-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Kategori Produk</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">Pilih kategori dan lihat warna yang tersedia untuk setiap produk</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($categoriesWithColors as $item)
            <div class="bg-white border-2 border-gray-100 rounded-2xl p-8 hover:shadow-2xl hover:border-emerald-300 transition-all duration-300 group cursor-pointer transform hover:-translate-y-2" onclick="window.location='{{ route('products.index', ['category' => $item['category']->slug]) }}'">
                <div class="flex items-start mb-6">
                    <div class="bg-gradient-to-br from-emerald-500 to-teal-500 p-4 rounded-xl mr-4 group-hover:scale-110 transition-transform shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-emerald-600 transition-colors mb-2">{{ $item['category']->name }}</h3>
                        @if($item['category']->description)
                            <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">{{ Str::limit($item['category']->description, 80) }}</p>
                        @endif
                    </div>
                </div>
                
                @if($item['colors']->count() > 0)
                <div class="mt-6">
                    <p class="text-xs font-bold text-gray-700 mb-4 uppercase tracking-wider">Warna Tersedia</p>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($item['colors']->take(6) as $color)
                        <div 
                            class="w-10 h-10 rounded-xl border-2 border-gray-200 shadow-md hover:scale-125 hover:shadow-xl hover:z-10 transition-all cursor-pointer relative group/color"
                            style="background-color: {{ $color->hex_code ?? '#cccccc' }}"
                            title="{{ $color->name }} ({{ $color->hex_code ?? 'N/A' }})"
                        >
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover/color:block bg-gray-900 text-white text-xs rounded-lg px-3 py-2 whitespace-nowrap z-20 shadow-xl">
                                {{ $color->name }}
                                <br><span class="font-mono">{{ $color->hex_code ?? 'N/A' }}</span>
                            </div>
                        </div>
                        @endforeach
                        @if($item['colors']->count() > 6)
                            <div class="w-10 h-10 rounded-xl border-2 border-emerald-300 flex items-center justify-center bg-emerald-50 shadow-md">
                                <span class="text-xs font-bold text-emerald-600">+{{ $item['colors']->count() - 6 }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <div class="mt-8 pt-6 border-t-2 border-gray-100">
                    <span class="text-emerald-600 font-bold text-sm flex items-center group-hover:translate-x-2 transition-transform">
                        Lihat Produk
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


<!-- Featured Products - Enhanced Interactive Design -->
@if($featuredProducts->count() > 0)
<section class="py-20 bg-white relative overflow-hidden">
    <!-- Decorative Background -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, #10b981 1px, transparent 0); background-size: 50px 50px;"></div>
    </div>
    
    <!-- Floating Gradient Orbs -->
    <div class="absolute top-20 right-10 w-96 h-96 bg-emerald-200/20 rounded-full filter blur-3xl animate-pulse-slow"></div>
    <div class="absolute bottom-20 left-10 w-96 h-96 bg-teal-200/20 rounded-full filter blur-3xl animate-pulse-slow" style="animation-delay: 2s;"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12">
            <div class="inline-block mb-4">
                <span class="bg-emerald-100 text-emerald-700 px-5 py-2 rounded-full text-sm font-bold uppercase tracking-wider">
                    ⭐ Pilihan Terbaik
                </span>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Produk Unggulan</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">Pilihan produk terbaik dengan kualitas premium untuk kebutuhan Anda</p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach($featuredProducts->take(4) as $product)
            <div class="group relative bg-white border-2 border-gray-100 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-emerald-300 transition-all duration-500 transform hover:-translate-y-2">
                <!-- Hover Shine Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/50 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out pointer-events-none z-10"></div>
                
                <div class="flex flex-col md:flex-row h-full">
                    <!-- Image Section - Fixed Size & Enhanced -->
                    <div class="md:w-2/5 bg-gradient-to-br from-gray-50 to-gray-100 p-6 flex items-center justify-center group-hover:from-emerald-50 group-hover:to-teal-50 transition-colors duration-500 relative overflow-hidden">
                        <!-- Decorative Elements -->
                        <div class="absolute top-4 right-4 bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            Premium
                        </div>
                        
                        <div class="relative w-full h-48 flex items-center justify-center">
                            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-700 filter group-hover:drop-shadow-2xl">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-100 rounded-lg">
                                    <svg class="w-20 h-20 text-gray-300 group-hover:text-gray-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Info Section -->
                    <div class="md:w-3/5 p-6 flex flex-col relative">
                        <!-- Header -->
                        <div class="mb-4">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex-1 pr-2">
                                    <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-emerald-600 transition-colors duration-300 line-clamp-2 leading-snug">
                                        {{ $product->name }}
                                    </h3>
                                    @if($product->product_code)
                                        <p class="text-xs text-gray-500 font-mono mt-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                            </svg>
                                            {{ $product->product_code }}
                                        </p>
                                    @endif
                                </div>
                                <span class="bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap shadow-sm border border-emerald-100 group-hover:bg-emerald-100 transition-colors">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                            
                            <div class="flex items-center space-x-3 text-sm">
                                <span class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="font-semibold text-gray-700">{{ $product->brand->name }}</span>
                                </span>
                                @if($product->type)
                                    <span class="text-gray-400">•</span>
                                    <span class="text-gray-600">{{ $product->type }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Colors Section -->
                        @if($product->colors && $product->colors->count() > 0)
                        <div class="mb-4 pb-4 border-b border-gray-100">
                            <p class="text-xs font-bold text-gray-700 mb-3 uppercase tracking-wide flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                </svg>
                                Warna Tersedia ({{ $product->colors->count() }})
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->colors->take(5) as $color)
                                    <div class="group/color relative">
                                        <div class="w-8 h-8 rounded-lg border-2 border-gray-200 shadow-sm hover:scale-125 hover:shadow-lg hover:z-10 transition-all cursor-pointer" 
                                             style="background-color: {{ $color->hex_code }}"
                                             title="{{ $color->name }}">
                                        </div>
                                        <!-- Tooltip -->
                                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover/color:block bg-gray-900 text-white text-xs rounded-lg px-3 py-1.5 whitespace-nowrap z-20 shadow-xl">
                                            {{ $color->name }}
                                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div>
                                        </div>
                                    </div>
                                @endforeach
                                @if($product->colors->count() > 5)
                                    <div class="w-8 h-8 rounded-lg border-2 border-emerald-200 flex items-center justify-center bg-emerald-50 shadow-sm hover:bg-emerald-100 transition-colors">
                                        <span class="text-xs font-bold text-emerald-600">+{{ $product->colors->count() - 5 }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif
                        
                        <!-- Description Preview -->
                        @if($product->description)
                        <div class="mb-4 flex-1">
                            <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                                {{ Str::limit($product->description, 100) }}
                            </p>
                        </div>
                        @endif
                        
                        <!-- Footer with CTA -->
                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                            <!-- Package Size -->
                            @if($product->package_size)
                            <div class="flex items-center text-xs text-gray-600">
                                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <span class="font-medium">{{ $product->package_size }}</span>
                            </div>
                            @endif
                            
                            <!-- CTA Button -->
                            <a href="{{ route('products.show', $product->slug) }}" 
                               class="inline-flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm shadow-lg hover:shadow-xl hover:from-emerald-700 hover:to-teal-700 group-hover:translate-x-1 transition-all duration-300">
                                <span>Lihat Detail</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center space-x-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-10 py-4 rounded-xl font-bold text-lg hover:from-emerald-700 hover:to-teal-700 transition-all shadow-xl hover:shadow-2xl transform hover:-translate-y-1 group">
                <span>Lihat Semua Produk</span>
                <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, #ffffff 1px, transparent 0); background-size: 50px 50px;"></div>
    </div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-bold mb-4">Butuh Bantuan Memilih Cat?</h2>
        <p class="text-xl text-emerald-50 mb-8 max-w-2xl mx-auto leading-relaxed">Tim profesional kami siap membantu Anda menemukan cat yang tepat untuk kebutuhan Anda</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if($storeInfo->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $storeInfo->whatsapp) }}" target="_blank" class="inline-flex items-center space-x-2 bg-white text-emerald-600 px-10 py-4 rounded-xl font-semibold hover:bg-emerald-50 transition-all shadow-2xl hover:shadow-white/50 transform hover:-translate-y-1">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                <span>Chat WhatsApp</span>
            </a>
            @endif
            <a href="{{ route('store.index') }}" class="bg-transparent border-3 border-white text-white px-10 py-4 rounded-xl font-semibold hover:bg-white/10 transition-all shadow-xl hover:shadow-2xl transform hover:-translate-y-1 backdrop-blur-sm">
                Informasi Lengkap
            </a>
        </div>
    </div>
</section>
@endsection