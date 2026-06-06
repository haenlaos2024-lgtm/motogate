/**
 * Performance Optimization Script
 * Lazy loading, preload optimization, and monitoring
 */

// Lazy loading for images
document.addEventListener('DOMContentLoaded', function() {
  // Lazy load images using Intersection Observer
  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src || img.src;
          img.classList.remove('lazy');
          imageObserver.unobserve(img);
        }
      });
    }, {
      rootMargin: '50px'
    });

    document.querySelectorAll('img.lazy').forEach(img => imageObserver.observe(img));
  }

  // Preload links on hover
  document.querySelectorAll('a[href*=".php"]').forEach(link => {
    link.addEventListener('mouseenter', () => {
      const href = link.getAttribute('href');
      if (href) {
        const link_preload = document.createElement('link');
        link_preload.rel = 'prefetch';
        link_preload.href = href;
        document.head.appendChild(link_preload);
      }
    });
  });

  // Performance monitoring
  if (window.performance && window.performance.timing) {
    window.addEventListener('load', function() {
      const perfData = window.performance.timing;
      const pageLoadTime = (perfData.loadEventEnd > 0 && perfData.navigationStart > 0) 
        ? perfData.loadEventEnd - perfData.navigationStart 
        : 0;
      
      if (pageLoadTime > 0) {
        console.log('Page Load Time:', pageLoadTime + 'ms');
      }
    }, false);
  }

  // Defer non-critical resources
  setTimeout(() => {
    const links = document.querySelectorAll('link[data-preload="false"]');
    links.forEach(link => {
      link.rel = 'stylesheet';
    });
  }, 1000);
});

// Enable service worker for offline support (optional)
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('../sw.js').catch(() => {
      // Service worker not available
    });
  });
}
