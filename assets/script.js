$(document).ready(function () {
    // Application state
    const state = {
        filters: {
            search: '',
            genre: '',
            year: '',
            artistType: '',
            letter: ''
        },
        // No pagination: we'll load all results at once
        pagination: {
            currentPage: 1,
            pageSize: 100000,
            totalPages: 1,
            totalItems: 0
        },
        sort: {
            field: 'name',
            direction: 'asc'
        },
        availableGenres: [],
        availableYears: []
    };

    // API configuration
    const config = {
        uiUrl: 'ui_api.php',
        apiUrl: 'music_api.php',
        debounceDelay: 500
    };

    // Initialize application
    function init() {
        initializeUI();
        setupEventListeners();
        loadSongs();
        loadFilterOptions();
    }

    // Initialize UI components
    function initializeUI() {
        // Create alphabet navigation
        let alphabetHtml = '';
        for (let i = 65; i <= 90; i++) {
            const letter = String.fromCharCode(i);
            alphabetHtml += `<div class="letter" data-letter="${letter}">${letter}</div>`;
        }
        alphabetHtml += `<div class="letter active" data-letter="">All</div>`;
        $('#alphabetNav').html(alphabetHtml);
        $.ajax({
            url: config.uiUrl,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    updateConnectionStatus('Connected to MySQL', 'status-connected');
                    renderFilters(response.data);
                } else {
                    updateConnectionStatus('Error: ' + response.error, 'status-error');
                    renderError(response.error);
                }
            },
            error: function (xhr, status, error) {
                updateConnectionStatus('Connection failed: ' + error, 'status-error');
                renderError('Failed to load data from server: ' + error);
            },
            complete: function () {
                hideLoading();
            }
        });
    }


    // Setup event listeners
    function setupEventListeners() {
        // Search input with debounce
        let searchTimeout;
        $('#searchInput').on('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                state.filters.search = $(this).val();
                state.pagination.currentPage = 1;
                loadSongs();
            }, config.debounceDelay);
        });

        // Clear search
        $('#clearSearch').on('click', function () {
            $('#searchInput').val('');
            state.filters.search = '';
            state.pagination.currentPage = 1;
            loadSongs();
        });

        // No page size selector (pagination removed)

        // Filter selectors
        $('#genreFilter, #yearFilter, #artistTypeFilter').on('change', function () {
            updateFiltersFromSelects();
            state.pagination.currentPage = 1;
            loadSongs();
        });

        // Alphabet navigation
        $('#alphabetNav').on('click', '.letter', function () {
            $('#alphabetNav .letter').removeClass('active');
            $(this).addClass('active');
            state.filters.letter = $(this).data('letter');
            state.pagination.currentPage = 1;
            loadSongs();
        });

        // Sortable headers
        $('.sortable').on('click', function () {
            const field = $(this).data('sort');
            if (state.sort.field === field) {
                state.sort.direction = state.sort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                state.sort.field = field;
                state.sort.direction = 'asc';
            }
            updateSortIndicators();
            loadSongs();
        });

        // Clear filters
        $('#clearFilters').on('click', clearAllFilters);

        // Mobile: toggle filter panel
        $('.filter-toggle').on('click', function () {
            // only act on mobile widths
            if (window.matchMedia('(max-width: 767.98px)').matches) {
                const panel = $(this).closest('.filter-panel');
                const isOpen = panel.hasClass('open');
                panel.toggleClass('open', !isOpen);
                $(this).attr('aria-expanded', (!isOpen).toString());
            }
        });
    }

    // Update filters from select elements
    function updateFiltersFromSelects() {
        state.filters.genre = $('#genreFilter').val();
        state.filters.year = $('#yearFilter').val();
        state.filters.artistType = $('#artistTypeFilter').val();
    }

    // Update sort indicators
    function updateSortIndicators() {
        $('.sortable').removeClass('active');
        $(`.sortable[data-sort="${state.sort.field}"]`).addClass('active');

        $('.sort-arrow').html('▼');
        const activeArrow = $(`.sortable[data-sort="${state.sort.field}"] .sort-arrow`);
        activeArrow.html(state.sort.direction === 'asc' ? '▲' : '▼');
    }

    // Load songs from MySQL
    function loadSongs() {
        showLoading();

        const params = {
            page: state.pagination.currentPage,
            pageSize: state.pagination.pageSize,
            search: state.filters.search,
            genre: state.filters.genre,
            year: state.filters.year,
            artistType: state.filters.artistType,
            letter: state.filters.letter,
            sortField: state.sort.field,
            sortDirection: state.sort.direction
        };

        $.ajax({
            url: config.apiUrl,
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    updateConnectionStatus('Connected to MySQL', 'status-connected');
                    renderTable(response.songs);
                    // Pagination removed: no pagination or stats updates
                } else {
                    updateConnectionStatus('Error: ' + response.error, 'status-error');
                    renderError(response.error);
                }
            },
            error: function (xhr, status, error) {
                updateConnectionStatus('Connection failed: ' + error, 'status-error');
                renderError('Failed to load data from server: ' + error);
            },
            complete: function () {
                hideLoading();
            }
        });
    }

    // Load filter options (genres and years)
    function loadFilterOptions() {
        // Load initial options from a separate endpoint or first load
        // For now, we'll load them dynamically as we get data
    }

    // Render table
    function renderTable(songs) {
        if (!songs || songs.length === 0) {
            $('#songTableBody').html(`
                        <tr class="fade-in">
                            <td colspan="6" class="text-center py-5">
                                <div class="no-results">
                                    <i class="fas fa-music fa-3x mb-3 text-muted"></i>
                                    <h5 class="text-muted">No songs found in database</h5>
                                    <p class="text-muted">Try adjusting your search or filters</p>
                                    <button class="btn btn-primary btn-sm" onclick="clearAllFilters()">
                                        <i class="fas fa-times me-1"></i>Clear Filters
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `);
            return;
        }

        const tableHtml = songs.map(song => `
                    <tr class="fade-in">
                        <td>
                            <div class="table-song-name">${song.name}</div>
                        </td>
                        <td>
                            <div class="table-artist">${song.artist}</div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">${song.genre}</span>
                        </td>
                       
                        <td>${song.year}</td>
                      
                        <td>
                            <span class="badge bg-info">${song.artistType}</span>
                        </td>
                        
                    </tr>
                `).join('');

        $('#songTableBody').html(tableHtml);
    }

    // Render error state
    function renderError(message) {
        $('#songTableBody').html(`
                    <tr class="fade-in">
                        <td colspan="6" class="text-center py-5">
                            <div class="no-results">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3 text-danger"></i>
                                <h5 class="text-danger">Database Error</h5>
                                <p class="text-muted">${message}</p>
                                <button class="btn btn-primary btn-sm" onclick="loadSongs()">
                                    <i class="fas fa-redo me-1"></i>Retry
                                </button>
                            </div>
                        </td>
                    </tr>
                `);
    }


    //Render filter interface
    function renderFilters(data) {
        const { genres, years, artistTypes } = data;
        state.filters.genre = $('#genreFilter').val();
        state.filters.year = $('#yearFilter').val();
        state.filters.artistType = $('#artistTypeFilter').val();
        let genres_filter = genres.map((genre) => `
        <option value="${genre}">${genre}</option>
        `)
        $('#genreFilter').append(genres_filter);
        let years_filter = years.map((year) => `
        <option value="${year}">${year}</option>
        `)
        $('#yearFilter').append(years_filter);
        let artistTypes_filter = artistTypes.map((artistType) => `
        <option value="${artistType}">${artistType}</option>
        `)
        $('#artistTypeFilter').append(artistTypes_filter);
    }


    // Pagination and stats removed for full list view

    // Update connection status
    function updateConnectionStatus(message, statusClass) {
        $('#connectionStatus')
            .removeClass('status-connected status-error')
            .addClass(statusClass)
            .html(`<i class="fas fa-database me-2"></i><strong>Status:</strong> ${message}`);
    }

    // Show/hide loading
    function showLoading() {
        $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
        $('#loadingOverlay').fadeOut(200);
    }

    // Clear all filters
    function clearAllFilters() {
        // Reset search
        $('#searchInput').val('');
        state.filters.search = '';

        // Reset selects
        $('#genreFilter, #yearFilter, #artistTypeFilter').val('');

        // Reset alphabet
        $('#alphabetNav .letter').removeClass('active');
        $('#alphabetNav .letter[data-letter=""]').addClass('active');
        state.filters.letter = '';

        // Reset filters
        state.filters = {
            search: '',
            genre: '',
            year: '',
            artistType: '',
            letter: ''
        };

        loadSongs();
    }

    // Action functions
    window.playSong = function (id) {
        showToast(`Playing song ID: ${id}`, 'success');
    };

    window.editSong = function (id) {
        showToast(`Editing song ID: ${id}`, 'info');
    };

    window.deleteSong = function (id) {
        if (confirm('Are you sure you want to delete this song?')) {
            showToast(`Deleted song ID: ${id}`, 'warning');
            // In real app, make AJAX call to delete from MySQL
        }
    };

    window.clearAllFilters = clearAllFilters;
    window.loadSongs = loadSongs;

    // Toast notification
    function showToast(message, type = 'info') {
        // Simple alert for demo
        const alertClass = type === 'success' ? 'alert-success' :
            type === 'warning' ? 'alert-warning' : 'alert-info';

        const toast = $(`
                    <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                         style="top: 20px; right: 20px; z-index: 1050; min-width: 300px;">
                        <strong>${type.toUpperCase()}:</strong> ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `);

        $('body').append(toast);
        setTimeout(() => toast.alert('close'), 3000);
    }

    // Initialize the application
    init();
});