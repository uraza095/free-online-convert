            document.addEventListener('DOMContentLoaded', function() {
                const navInner = document.getElementById('headerNavInner');
                const btnLeft = document.getElementById('navScrollLeft');
                const btnRight = document.getElementById('navScrollRight');
                const fadeLeft = document.getElementById('headerNavFadeLeft');
                const fadeRight = document.getElementById('headerNavFadeRight');

                if (!navInner) return;

                function updateScrollControls() {
                    const scrollLeft = navInner.scrollLeft;
                    const maxScroll = navInner.scrollWidth - navInner.clientWidth;
                    const hasOverflow = maxScroll > 4;

                    if (!hasOverflow) {
                        btnLeft && btnLeft.classList.remove('visible');
                        btnRight && btnRight.classList.remove('visible');
                        fadeLeft && fadeLeft.classList.remove('visible');
                        fadeRight && fadeRight.classList.remove('visible');
                        return;
                    }

                    if (btnLeft && fadeLeft) {
                        if (scrollLeft > 6) {
                            btnLeft.classList.add('visible');
                            fadeLeft.classList.add('visible');
                        } else {
                            btnLeft.classList.remove('visible');
                            fadeLeft.classList.remove('visible');
                        }
                    }

                    if (btnRight && fadeRight) {
                        if (scrollLeft < maxScroll - 6) {
                            btnRight.classList.add('visible');
                            fadeRight.classList.add('visible');
                        } else {
                            btnRight.classList.remove('visible');
                            fadeRight.classList.remove('visible');
                        }
                    }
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
                        updateScrollControls();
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
                    updateScrollControls();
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

                navInner.addEventListener('scroll', updateScrollControls, { passive: true });
                window.addEventListener('resize', updateScrollControls);

                // Initial check
                updateScrollControls();
                setTimeout(updateScrollControls, 100);
            });
