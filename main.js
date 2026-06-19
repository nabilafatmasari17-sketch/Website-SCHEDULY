document.addEventListener('DOMContentLoaded', function() {
    // Mobile sidebar toggle
    const toggle = document.querySelector('.mobile-toggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:99;display:none;backdrop-filter:blur(2px);';
    document.body.appendChild(overlay);

    if (toggle && sidebar) {
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.style.display = 'none';
        });
    }

    // Mobile nav toggle for landing page
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.querySelector('.nav-links');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
            navLinks.style.position = 'absolute';
            navLinks.style.top = '72px';
            navLinks.style.left = '0';
            navLinks.style.right = '0';
            navLinks.style.background = 'rgba(59,2,112,0.98)';
            navLinks.style.flexDirection = 'column';
            navLinks.style.padding = '20px';
            navLinks.style.gap = '16px';
            navLinks.style.borderRadius = '0 0 16px 16px';
        });
    }

    // Delete confirmation modal
    window.confirmDelete = function(url) {
        const modalHtml = `
            <div class="modal-overlay" id="deleteModal" onclick="if(event.target===this)closeModal()">
                <div class="modal-box">
                    <div class="modal-icon danger"><i class="fas fa-trash-alt"></i></div>
                    <h3>Konfirmasi Hapus</h3>
                    <p>Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
                    <div class="modal-actions">
                        <button class="btn btn-outline" onclick="closeModal()">Batal</button>
                        <a href="${url}" class="btn btn-danger">Ya, Hapus</a>
                    </div>
                </div>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    };

    window.closeModal = function() {
        const modal = document.getElementById('deleteModal');
        if (modal) {
            modal.style.opacity = '0';
            setTimeout(() => modal.remove(), 200);
        }
    };

    // Auto-dismiss alerts
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s, transform 0.5s';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Animate stat counters
    document.querySelectorAll('.stat-value').forEach(el => {
        const target = parseInt(el.textContent);
        if (isNaN(target)) return;
        el.textContent = '0';
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 30));
        const interval = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(interval); }
            el.textContent = current;
        }, 30);
    });

    // ============== ENHANCED SEARCH ==============
    const searchInput = document.querySelector('.top-bar .search-box input');
    if (searchInput) {
        const searchBox = searchInput.closest('.search-box');
        
        // Create search results dropdown
        let resultsDiv = document.createElement('div');
        resultsDiv.className = 'search-results';
        searchBox.appendChild(resultsDiv);

        // Collect all searchable content on the page
        function getSearchableItems() {
            const items = [];
            
            // Search table rows
            document.querySelectorAll('table tbody tr').forEach(row => {
                const cells = row.querySelectorAll('td');
                const text = row.textContent.trim();
                let title = '';
                // Get the most meaningful cell (usually name or title)
                cells.forEach(cell => {
                    const strong = cell.querySelector('strong');
                    if (strong) title = strong.textContent.trim();
                });
                if (!title && cells.length > 1) title = cells[1]?.textContent?.trim() || cells[0]?.textContent?.trim();
                items.push({ type: 'table', text: text, title: title, element: row });
            });

            // Search cards
            document.querySelectorAll('.card-header h3').forEach(h3 => {
                const card = h3.closest('.card');
                if (card) {
                    items.push({ type: 'card', text: card.textContent.trim(), title: h3.textContent.trim(), element: card });
                }
            });

            // Search schedule cards
            document.querySelectorAll('.schedule-card').forEach(card => {
                const name = card.querySelector('.course-name')?.textContent?.trim() || '';
                items.push({ type: 'schedule', text: card.textContent.trim(), title: name, element: card });
            });

            // Search stat cards
            document.querySelectorAll('.stat-card').forEach(card => {
                const label = card.querySelector('.stat-label')?.textContent?.trim() || '';
                items.push({ type: 'stat', text: card.textContent.trim(), title: label, element: card });
            });

            // Search today items
            document.querySelectorAll('.today-item').forEach(item => {
                const name = item.querySelector('h4')?.textContent?.trim() || '';
                items.push({ type: 'schedule', text: item.textContent.trim(), title: name, element: item });
            });

            // Search announcements
            document.querySelectorAll('.announcement-item').forEach(item => {
                const title = item.querySelector('h4')?.textContent?.trim() || '';
                items.push({ type: 'announcement', text: item.textContent.trim(), title: title, element: item });
            });

            return items;
        }

        // Highlight matching text
        function highlightText(text, query) {
            if (!query) return text;
            const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
            return text.replace(regex, '<mark style="background:rgba(111,0,255,0.15);padding:0 2px;border-radius:3px;">$1</mark>');
        }

        // Also filter table rows visually
        function filterTableRows(query) {
            document.querySelectorAll('table tbody tr').forEach(row => {
                if (!query) {
                    row.style.display = '';
                    return;
                }
                row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
            });
        }

        let searchTimeout;
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Filter table rows
                filterTableRows(query);

                if (!query) {
                    resultsDiv.classList.remove('active');
                    return;
                }

                const items = getSearchableItems();
                const matches = items.filter(item => item.text.toLowerCase().includes(query));

                if (matches.length === 0) {
                    resultsDiv.innerHTML = `
                        <div class="search-no-results">
                            <i class="fas fa-search"></i>
                            Tidak ada hasil untuk "<strong>${highlightText(query, query)}</strong>"
                        </div>`;
                    resultsDiv.classList.add('active');
                    return;
                }

                // Group by type
                const grouped = {};
                matches.forEach(m => {
                    const label = { table: 'Data Tabel', card: 'Kartu', schedule: 'Jadwal', stat: 'Statistik', announcement: 'Pengumuman' }[m.type] || 'Lainnya';
                    if (!grouped[label]) grouped[label] = [];
                    if (grouped[label].length < 5) grouped[label].push(m);
                });

                let html = '';
                for (const [group, items] of Object.entries(grouped)) {
                    html += `<div class="search-results-header">${group} (${items.length})</div>`;
                    items.forEach(item => {
                        const icon = { 'Data Tabel': 'fa-table', 'Jadwal': 'fa-calendar', 'Statistik': 'fa-chart-bar', 'Pengumuman': 'fa-bullhorn' }[group] || 'fa-file';
                        const iconClass = group === 'Data Tabel' ? 'sr-table' : 'sr-page';
                        html += `
                            <div class="search-result-item" data-element-id="${Math.random().toString(36).substr(2,9)}">
                                <div class="search-result-icon ${iconClass}"><i class="fas ${icon}"></i></div>
                                <div class="sr-text">
                                    <strong>${highlightText(item.title || 'Item', query)}</strong>
                                    <span>${highlightText(item.text.substring(0, 80), query)}...</span>
                                </div>
                            </div>`;
                        // Store reference
                        item.element._searchRef = true;
                    });
                }

                resultsDiv.innerHTML = html;
                resultsDiv.classList.add('active');

                // Click to scroll to element
                resultsDiv.querySelectorAll('.search-result-item').forEach((el, i) => {
                    el.addEventListener('click', () => {
                        const flatMatches = matches.slice(0, 15);
                        if (flatMatches[i] && flatMatches[i].element) {
                            flatMatches[i].element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            flatMatches[i].element.style.transition = 'box-shadow 0.3s, outline 0.3s';
                            flatMatches[i].element.style.outline = '2px solid var(--primary-400)';
                            flatMatches[i].element.style.boxShadow = '0 0 0 4px rgba(111,0,255,0.15)';
                            setTimeout(() => {
                                flatMatches[i].element.style.outline = 'none';
                                flatMatches[i].element.style.boxShadow = '';
                            }, 2000);
                            resultsDiv.classList.remove('active');
                        }
                    });
                });
            }, 200);
        });

        // Close on click outside
        document.addEventListener('click', (e) => {
            if (!searchBox.contains(e.target)) {
                resultsDiv.classList.remove('active');
            }
        });

        // Close on Escape
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                resultsDiv.classList.remove('active');
                searchInput.blur();
            }
        });
    }

    // Form loading state
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn && !btn.classList.contains('no-loading')) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            }
        });
    });

    // Escape close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    // Smooth scroll for landing page anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Landing nav scroll effect
    const landingNav = document.querySelector('.landing-nav');
    if (landingNav) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                landingNav.style.background = 'rgba(59,2,112,0.98)';
                landingNav.style.boxShadow = '0 4px 20px rgba(0,0,0,0.3)';
            } else {
                landingNav.style.background = 'rgba(59,2,112,0.95)';
                landingNav.style.boxShadow = 'none';
            }
        });
    }

    // Intersection Observer for fade-in animations
    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                fadeObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.feature-card, .role-card, .about-content, .about-visual').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        fadeObserver.observe(el);
    });

    // ============== MARQUEE SCHEDULE DUPLICATION ==============
    const marqueeTrack = document.querySelector('.schedule-marquee-track');
    if (marqueeTrack) {
        // Duplicate items for seamless loop
        const items = marqueeTrack.innerHTML;
        marqueeTrack.innerHTML = items + items;
    }
});
