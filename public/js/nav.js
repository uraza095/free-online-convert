(function() {
    function initNav() {
        const navInner = document.getElementById('headerNavInner');
        const btnLeft = document.getElementById('navScrollLeft');
        const btnRight = document.getElementById('navScrollRight');
        const fadeLeft = document.getElementById('headerNavFadeLeft');
        const fadeRight = document.getElementById('headerNavFadeRight');

        if (!navInner) return;

        // Track last-applied visibility state to avoid dirtying styles unnecessarily
        let state = { left: null, right: null, fadeL: null, fadeR: null };

        function setVisible(el, key, on) {
            if (state[key] === on) return;
            state[key] = on;
            if (el) el.classList.toggle('visible', on);
        }

        // Batch geometry reads and writes in rAF to avoid forced reflows
        let rafPending = false;
        function updateScrollControls() {
            if (rafPending) return;
            rafPending = true;

            requestAnimationFrame(function() {
                rafPending = false;
                // Read phase: batch all layout queries together
                const scrollLeft = navInner.scrollLeft;
                const scrollWidth = navInner.scrollWidth;
                const clientWidth = navInner.clientWidth;
                const maxScroll = scrollWidth - clientWidth;
                const hasOverflow = maxScroll > 4;
                const showLeft = hasOverflow && scrollLeft > 6;
                const showRight = hasOverflow && scrollLeft < maxScroll - 6;

                // Write phase: mutate DOM only after all reads complete
                if (!hasOverflow) {
                    setVisible(btnLeft, 'left', false);
                    setVisible(btnRight, 'right', false);
                    setVisible(fadeLeft, 'fadeL', false);
                    setVisible(fadeRight, 'fadeR', false);
                } else {
                    setVisible(btnLeft, 'left', showLeft);
                    setVisible(fadeLeft, 'fadeL', showLeft);
                    setVisible(btnRight, 'right', showRight);
                    setVisible(fadeRight, 'fadeR', showRight);
                }
            });
        }

        // Scroll with navigation buttons
        const SCROLL_STEP = 260;
        if (btnLeft) {
            btnLeft.addEventListener('click', function(e) {
                e.preventDefault();
                navInner.scrollBy({ left: -SCROLL_STEP, behavior: 'smooth' });
            });
        }
        if (btnRight) {
            btnRight.addEventListener('click', function(e) {
                e.preventDefault();
                navInner.scrollBy({ left: SCROLL_STEP, behavior: 'smooth' });
            });
        }

        // Mouse wheel horizontal scrolling
        navInner.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0 && e.deltaX === 0) {
                e.preventDefault();
                navInner.scrollLeft += e.deltaY;
                updateScrollControls();
            }
        }, { passive: true });

        // Drag to scroll
        let isDown = false;
        let startX = 0;
        let scrollLeftInitial = 0;
        let hasDragged = false;
        let navInnerLeft = 0;

        navInner.addEventListener('mousedown', function(e) {
            if (e.button !== 0) return;
            isDown = true;
            hasDragged = false;
            navInnerLeft = navInner.getBoundingClientRect().left;
            startX = e.clientX - navInnerLeft;
            scrollLeftInitial = navInner.scrollLeft;
            navInner.classList.add('is-dragging');
        });

        window.addEventListener('mousemove', function(e) {
            if (!isDown) return;
            const x = e.clientX - navInnerLeft;
            const walk = x - startX;
            if (Math.abs(walk) > 4) {
                hasDragged = true;
            }
            navInner.scrollLeft = scrollLeftInitial - walk;
            updateScrollControls();
        }, { passive: true });

        window.addEventListener('mouseup', function() {
            if (isDown) {
                isDown = false;
                navInner.classList.remove('is-dragging');
            }
        });

        // Prevent clicking link if user was dragging
        navInner.addEventListener('click', function(e) {
            if (hasDragged) {
                e.preventDefault();
                e.stopPropagation();
                hasDragged = false;
            }
        }, true);

        // Defer centering active item and controls update after initial paint
        requestAnimationFrame(function() {
            const activeItem = navInner.querySelector('.headerNavItem.active');
            if (activeItem) {
                const itemLeft = activeItem.offsetLeft;
                const itemWidth = activeItem.offsetWidth;
                const containerWidth = navInner.clientWidth;
                navInner.scrollLeft = itemLeft - (containerWidth / 2) + (itemWidth / 2);
            }
            updateScrollControls();
        });

        navInner.addEventListener('scroll', updateScrollControls, { passive: true });
        window.addEventListener('resize', updateScrollControls, { passive: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNav, { once: true });
    } else {
        initNav();
    }
})();
