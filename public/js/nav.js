            document.addEventListener('DOMContentLoaded', function() {
                const navInner = document.getElementById('headerNavInner');
                const btnLeft = document.getElementById('navScrollLeft');
                const btnRight = document.getElementById('navScrollRight');
                const fadeLeft = document.getElementById('headerNavFadeLeft');
                const fadeRight = document.getElementById('headerNavFadeRight');

                if (!navInner) return;

                // Track last-applied visibility state so we only touch the DOM
                // when something actually changes (avoids invalidating layout).
                let state = { left: null, right: null, fadeL: null, fadeR: null };

                function setVisible(el, key, on) {
                    if (state[key] === on) return;
                    state[key] = on;
                    if (el) el.classList.toggle('visible', on);
                }

                // All geometry reads happen here, batched, before any writes.
                function computeScrollState() {
                    const scrollLeft = navInner.scrollLeft;
                    const maxScroll = navInner.scrollWidth - navInner.clientWidth;
                    const hasOverflow = maxScroll > 4;
                    return {
                        hasOverflow,
                        showLeft: hasOverflow && scrollLeft > 6,
                        showRight: hasOverflow && scrollLeft < maxScroll - 6
                    };
                }

                function updateScrollControls() {
                    const s = computeScrollState();
                    if (!s.hasOverflow) {
                        setVisible(btnLeft, 'left', false);
                        setVisible(btnRight, 'right', false);
                        setVisible(fadeLeft, 'fadeL', false);
                        setVisible(fadeRight, 'fadeR', false);
                        return;
                    }
                    setVisible(btnLeft, 'left', s.showLeft);
                    setVisible(fadeLeft, 'fadeL', s.showLeft);
                    setVisible(btnRight, 'right', s.showRight);
                    setVisible(fadeRight, 'fadeR', s.showRight);
                }

                // Coalesce bursts of events (scroll/mousemove/resize) into one
                // update per animation frame: reads and writes stay batched.
                let rafPending = false;
                function scheduleUpdate() {
                    if (rafPending) return;
                    rafPending = true;
                    requestAnimationFrame(function() {
                        rafPending = false;
                        updateScrollControls();
                    });
                }

                // Scroll with buttons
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
                        scheduleUpdate();
                    }
                }, { passive: false });

                // Drag to scroll
                let isDown = false;
                let startX = 0;
                let scrollLeftInitial = 0;
                let hasDragged = false;

                navInner.addEventListener('mousedown', function(e) {
                    // Only left click
                    if (e.button !== 0) return;
                    isDown = true;
                    hasDragged = false;
                    startX = e.pageX - navInner.offsetLeft;
                    scrollLeftInitial = navInner.scrollLeft;
                    navInner.classList.add('is-dragging');
                });

                window.addEventListener('mousemove', function(e) {
                    if (!isDown) return;
                    const x = e.pageX - navInner.offsetLeft;
                    const walk = (x - startX);
                    if (Math.abs(walk) > 4) {
                        hasDragged = true;
                    }
                    navInner.scrollLeft = scrollLeftInitial - walk;
                    scheduleUpdate();
                });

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

                // Scroll active category into view on load
                const activeItem = navInner.querySelector('.headerNavItem.active');
                if (activeItem) {
                    const itemLeft = activeItem.offsetLeft;
                    const itemWidth = activeItem.offsetWidth;
                    const containerWidth = navInner.clientWidth;
                    navInner.scrollLeft = itemLeft - (containerWidth / 2) + (itemWidth / 2);
                }

                navInner.addEventListener('scroll', scheduleUpdate, { passive: true });
                window.addEventListener('resize', scheduleUpdate);

                // Initial check
                updateScrollControls();
                setTimeout(scheduleUpdate, 100);
            });
