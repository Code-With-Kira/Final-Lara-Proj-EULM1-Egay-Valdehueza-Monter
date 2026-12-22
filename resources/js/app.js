import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.loadDashboardChart = () => import('chart.js/auto').then((module) => module.default);

Alpine.start();

const workspaceContent = document.querySelector('.ka-content');

if (workspaceContent && 'IntersectionObserver' in window) {
    const revealElements = workspaceContent.querySelectorAll(
        ':scope > *, .ka-panel, .ka-stat-card, .ka-insight-card, .ka-focus-hero, .overflow-hidden.rounded-xl'
    );
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('ka-scroll-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -24px 0px',
    });

    revealElements.forEach((element, index) => {
        element.classList.add('ka-scroll-reveal');
        element.style.setProperty('--ka-reveal-delay', `${Math.min(index * 45, 180)}ms`);
        revealObserver.observe(element);
    });
}

document.querySelectorAll('a[href]').forEach((link) => {
    link.addEventListener('click', (event) => {
        if (
            event.defaultPrevented
            || event.button !== 0
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey
            || (link.target && link.target !== '_self')
            || link.hasAttribute('download')
        ) {
            return;
        }

        const destination = new URL(link.href, window.location.href);
        const hashOnlyNavigation = destination.origin === window.location.origin
            && destination.pathname === window.location.pathname
            && destination.search === window.location.search
            && destination.hash !== window.location.hash;

        if (
            destination.origin === window.location.origin
            && destination.href !== window.location.href
            && !hashOnlyNavigation
        ) {
            document.body.classList.add('ka-navigation-pending');
        }
    });
});

document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (event.defaultPrevented || (form.target && form.target !== '_self')) {
            return;
        }

        const destination = new URL(form.action || window.location.href, window.location.href);

        if (destination.origin === window.location.origin) {
            document.body.classList.add('ka-navigation-pending');
        }
    });
});

window.addEventListener('pageshow', () => {
    document.body.classList.remove('ka-navigation-pending');
});

document.querySelectorAll('.overflow-x-auto').forEach((container) => {
    if (container.scrollWidth > container.clientWidth) {
        container.classList.add('ka-scrollable-table');
        container.tabIndex = 0;
        container.setAttribute('role', 'region');
        container.setAttribute('aria-label', 'Horizontally scrollable table');

        container.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
                return;
            }

            event.preventDefault();
            const distance = Math.max(40, container.clientWidth * 0.8);
            container.scrollBy({
                left: event.key === 'ArrowRight' ? distance : -distance,
            });
        });
    }
});

const sidebarNavigation = document.querySelector('.ka-sidebar-nav');

sidebarNavigation?.addEventListener('keydown', (event) => {
    const directions = {
        ArrowDown: 48,
        ArrowUp: -48,
        PageDown: sidebarNavigation.clientHeight * 0.8,
        PageUp: -sidebarNavigation.clientHeight * 0.8,
    };
    const distance = directions[event.key];

    if (distance === undefined) {
        return;
    }

    event.preventDefault();
    sidebarNavigation.scrollBy({ top: distance });
});
