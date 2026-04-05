/*==================== MAIN JS ====================*/
// Sticky Header & Close menu on scroll
window.addEventListener('scroll', () => {
    const header = document.getElementById('header');
    if (window.scrollY >= 50) {
        header.classList.add('scroll-header');
    } else {
        header.classList.remove('scroll-header');
    }

    // Close mobile menu if it is open while scrolling
    const navMenu = document.getElementById('nav-menu');
    const navToggle = document.getElementById('nav-toggle');
    if (navMenu && navMenu.classList.contains('show-menu')) {
        navMenu.classList.remove('show-menu');
        if (navToggle) {
            const icon = navToggle.querySelector('i');
            icon.classList.replace('bx-x', 'bx-menu');
        }
    }
});

// Mobile Menu Toggle
const navMenu = document.getElementById('nav-menu'),
      navToggle = document.getElementById('nav-toggle');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('show-menu');
        const icon = navToggle.querySelector('i');
        if (navMenu.classList.contains('show-menu')) {
            icon.classList.replace('bx-menu', 'bx-x');
        } else {
            icon.classList.replace('bx-x', 'bx-menu');
        }
    });
}

// Close menu when clicking on nav link (mobile)
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('show-menu');
        const icon = navToggle.querySelector('i');
        icon.classList.replace('bx-x', 'bx-menu');
    });
});

// Active Link Highlighting
const sections = document.querySelectorAll('section[id]');

function scrollActive() {
    const scrollY = window.scrollY;

    sections.forEach(current => {
        const sectionHeight = current.offsetHeight;
        const sectionTop = current.offsetTop - 100;
        const sectionId = current.getAttribute('id');
        const navLink = document.querySelector(`.nav-menu a[href*=${sectionId}]`);

        if (navLink) {
            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                navLink.classList.add('active');
            } else {
                navLink.classList.remove('active');
            }
        }
    });
}
window.addEventListener('scroll', scrollActive);

// Intersection Observer for Reveal Animations
const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.15
};

const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active-reveal');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

const revealElements = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right');
revealElements.forEach(el => observer.observe(el));

/*==================== LIGHTBOX LOGIC ====================*/
const lightbox = document.getElementById('portfolio-lightbox');
const lightboxMediaContainer = document.getElementById('lightbox-media-container');
const lightboxClose = document.querySelector('.lightbox-close');
const lightboxPrev = document.getElementById('lightbox-prev');
const lightboxNext = document.getElementById('lightbox-next');
const lightboxCaption = document.getElementById('lightbox-caption');
const lightboxCounter = document.getElementById('lightbox-counter');

let currentGallery = [];
let currentIndex = 0;

function openLightbox(mediaArray, title, startIndex = 0) {
    if (!mediaArray || mediaArray.length === 0) return;
    currentGallery = mediaArray;
    currentIndex = startIndex;
    if (title) {
        lightboxCaption.textContent = title;
    }
    
    updateLightboxMedia();
    lightbox.style.display = 'flex';
    // tiny delay to allow display flex to apply before opacity transition
    setTimeout(() => {
        lightbox.classList.add('show');
    }, 10);
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

function closeLightbox() {
    lightbox.classList.remove('show');
    setTimeout(() => {
        lightbox.style.display = 'none';
        lightboxMediaContainer.innerHTML = ''; // Clear video to stop playback
        document.body.style.overflow = 'auto';
    }, 300);
}

function updateLightboxMedia() {
    lightboxMediaContainer.innerHTML = ''; // Clear old content
    const currentItem = currentGallery[currentIndex];
    
    let currentMedia = '';
    let currentTitle = '';

    if (typeof currentItem === 'string') {
        currentMedia = currentItem;
    } else if (typeof currentItem === 'object' && currentItem !== null) {
        currentMedia = currentItem.path;
        currentTitle = currentItem.name;
    }
    
    if (currentTitle) {
        lightboxCaption.textContent = currentTitle;
    }

    // safe parsing
    let ext = '';
    if(currentMedia) {
       ext = currentMedia.split('.').pop().toLowerCase();
    }
    
    if (['mp4', 'mkv', 'webm'].includes(ext)) {
        const video = document.createElement('video');
        video.src = currentMedia;
        video.controls = true;
        video.autoplay = true;
        video.className = 'lightbox-video';
        lightboxMediaContainer.appendChild(video);
    } else {
        const img = document.createElement('img');
        img.src = currentMedia;
        img.className = 'lightbox-img';
        lightboxMediaContainer.appendChild(img);
    }
    
    lightboxCounter.textContent = `${currentIndex + 1} / ${currentGallery.length}`;
}

function prevMedia() {
    currentIndex = (currentIndex === 0) ? currentGallery.length - 1 : currentIndex - 1;
    updateLightboxMedia();
}

function nextMedia() {
    currentIndex = (currentIndex === currentGallery.length - 1) ? 0 : currentIndex + 1;
    updateLightboxMedia();
}

// Event Listeners for Portfolio Cards
document.addEventListener('DOMContentLoaded', () => {
    const portfolioCards = document.querySelectorAll('.portfolio-card');
    
    portfolioCards.forEach(card => {
        card.addEventListener('click', () => {
            const mediaData = card.getAttribute('data-media');
            const titleData = card.getAttribute('data-title');
            if (mediaData) {
                try {
                    const mediaArray = JSON.parse(mediaData);
                    openLightbox(mediaArray, titleData);
                } catch(e) {
                    console.error('Error parsing media JSON', e);
                }
            }
        });
    });
});

// Event Listeners for Lightbox Controls
if(lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
if(lightboxPrev) lightboxPrev.addEventListener('click', prevMedia);
if(lightboxNext) lightboxNext.addEventListener('click', nextMedia);

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (lightbox && lightbox.style.display === 'flex') {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') prevMedia();
        if (e.key === 'ArrowRight') nextMedia();
    }
});

/*==================== CATALOG LAZY LOGIC & TABS ====================*/
const catalogTabBtns = document.querySelectorAll('.catalog-tab-btn');
const catalogPanels = document.querySelectorAll('.catalog-panel');
const catalogDataJson = document.getElementById('catalog-data-json');

let catalogData = {};
if (catalogDataJson) {
    try {
        catalogData = JSON.parse(catalogDataJson.textContent);
    } catch(e) {
        console.error("Error parsing catalog JSON");
    }
}

if (catalogTabBtns.length > 0) {
    catalogTabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            catalogTabBtns.forEach(b => b.classList.remove('active'));
            catalogPanels.forEach(p => p.classList.remove('active'));

            btn.classList.add('active');

            const targetId = btn.getAttribute('data-target');
            const targetPanel = document.getElementById(targetId);
            const mfgName = btn.getAttribute('data-mfg');

            if (targetPanel) {
                // If it's empty, render it from JSON
                if (targetPanel.innerHTML.trim() === '' || targetPanel.innerHTML.trim() === '<!-- Amostras (swatches) renderizadas via Javascript somente após clique -->') {
                    targetPanel.innerHTML = ''; // clear comments
                    const linesData = catalogData[mfgName];
                    if (linesData) {
                        for (const [lineName, colors] of Object.entries(linesData)) {
                            // Create Line Group
                            const lineGroup = document.createElement('div');
                            lineGroup.className = 'catalog-line-group';
                            
                            const title = document.createElement('h3');
                            title.className = 'catalog-line-title';
                            title.textContent = lineName;
                            lineGroup.appendChild(title);
                            
                            const grid = document.createElement('div');
                            grid.className = 'catalog-grid';
                            
                            colors.forEach((color, index) => {
                                const swatch = document.createElement('div');
                                swatch.className = 'catalog-swatch';
                                
                                const imgWrapper = document.createElement('div');
                                imgWrapper.className = 'swatch-img-wrapper';
                                const img = document.createElement('img');
                                img.src = color.path;
                                img.alt = color.name;
                                img.loading = 'lazy';
                                imgWrapper.appendChild(img);
                                
                                const nameP = document.createElement('p');
                                nameP.className = 'swatch-name';
                                nameP.textContent = color.name;
                                
                                swatch.appendChild(imgWrapper);
                                swatch.appendChild(nameP);
                                
                                // Enlarge on click using existing Lightbox!
                                swatch.addEventListener('click', () => {
                                    openLightbox(colors, null, index);
                                });
                                
                                grid.appendChild(swatch);
                            });
                            
                            lineGroup.appendChild(grid);
                            targetPanel.appendChild(lineGroup);
                        }
                    }
                }
                targetPanel.classList.add('active');
            }
        });
    });
}
