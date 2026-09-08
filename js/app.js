(function() {
                const searchInput = document.getElementById('headerSearchInput');
                const searchDropdown = document.getElementById('headerSearchDropdown');
                const resultsList = document.getElementById('headerSearchResultsList');
                const searchForm = document.getElementById('headerSearchForm');
                let debounceTimer = null;

                if (!searchInput || !searchDropdown || !resultsList) return;

                // Live search fetch
                function performLiveSearch(query) {
                    query = query.trim();
                    if (query.length < 2) {
                        searchDropdown.classList.remove('active');
                        resultsList.innerHTML = '';
                        return;
                    }

                    fetch('/api/search?q=' + encodeURIComponent(query))
                        .then(function(res) { return res.json(); })
                        .then(function(data) {
                            const results = data.results || [];
                            if (results.length === 0) {
                                resultsList.innerHTML = `
                                    <div style="padding: 16px 14px; text-align: center; color: #64748b; font-size: 13px;">
                                        No tools found for "<strong>${escapeHtml(query)}</strong>"
                                    </div>
                                    <a href="/search?q=${encodeURIComponent(query)}" class="searchResultFooter">
                                        <span>View Search Results Page</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                `;
                            } else {
                                let html = '';
                                results.forEach(function(item) {
                                    html += `
                                        <a href="${item.url}" class="searchResultItem">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <i class="fas fa-wrench" style="color: #2563eb; font-size: 12px;"></i>
                                                <span>${escapeHtml(item.label)}</span>
                                            </div>
                                            <span class="catBadge">${escapeHtml(item.category)}</span>
                                        </a>
                                    `;
                                });
                                html += `
                                    <a href="/search?q=${encodeURIComponent(query)}" class="searchResultFooter">
                                        <span>See all results on search page</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                `;
                                resultsList.innerHTML = html;
                            }
                            searchDropdown.classList.add('active');
                        })
                        .catch(function() {
                            searchDropdown.classList.remove('active');
                        });
                }

                function escapeHtml(str) {
                    return str.replace(/[&<>'"]/g, function(tag) {
                        const chars = { '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' };
                        return chars[tag] || tag;
                    });
                }

                // Input listener with debounce
                searchInput.addEventListener('input', function(e) {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(function() {
                        performLiveSearch(e.target.value);
                    }, 180);
                });

                // Focus listener
                searchInput.addEventListener('focus', function() {
                    if (this.value.trim().length >= 2) {
                        searchDropdown.classList.add('active');
                    }
                });

                // Click outside to close
                document.addEventListener('click', function(e) {
                    if (!searchForm.contains(e.target)) {
                        searchDropdown.classList.remove('active');
                    }
                });

                // Global "/" keyboard shortcut
                document.addEventListener('keydown', function(e) {
                    if (e.key === '/' && document.activeElement !== searchInput && !['input', 'textarea'].includes((document.activeElement.tagName || '').toLowerCase())) {
                        e.preventDefault();
                        searchInput.focus();
                        searchInput.select();
                    }
                });
            })();