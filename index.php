<?php
// music_api.php - USING COMPOSER
// require_once __DIR__ . '/vendor/autoload.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>8 Bit Bar - Karaoke Songs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="./assets/styles.css">
    <link rel="favicon" type="image/x-icon" href="./assets/favicon.ico">
</head>

<body>
    <div class="container">
        <div class="header text-center">
            <div class="logo">
                <img src="./assets/images/logo.png" alt="logo">
            </div>
            <p class="lead">List of all karaoke songs</p>
        </div>

       <!---<div id="connectionStatus" class="connection-status status-connected">
           <i class="fas fa-database me-2"></i>
            <strong>Connected:</strong> Fetching data from MySQL Atlas...
        </div> -->

        <div class="search-box">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="search-icon input-group-text bg-primary text-white">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control"
                            placeholder="Search by song name or artist...">
                        <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
            </div>
        </div>

        <div class="row">
            <div class="col-md-2">
                <div class="filter-panel">
                    <h5 class="filter-title d-flex align-items-center justify-content-between">
                        <span><i class="fas fa-filter me-2"></i>Filters</span>
                        <button type="button" class="btn btn-sm btn-link text-white d-md-none filter-toggle" aria-expanded="false" aria-controls="filterContent">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </h5>
                    <div id="filterContent" class="filter-content">
                    <div class="filter-group">
                        <label class="filter-title">Genre</label>
                        <select class="form-select form-select-sm" id="genreFilter">
                            <option value="">All Genres</option>
                            <!-- Genres will be loaded dynamically -->
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-title">Year</label>
                        <select class="form-select form-select-sm" id="yearFilter">
                            <option value="">All Years</option>
                            <!-- Years will be loaded dynamically -->
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-title">Artist Type</label>
                        <select class="form-select form-select-sm" id="artistTypeFilter">
                            <option value="">All Types</option>
                        </select>
                    </div>

                    <button id="clearFilters" class="btn btn-outline-secondary btn-sm mt-2 w-100">
                        <i class="fas fa-times me-1"></i>Clear All Filters
                    </button>
                    </div>
                </div>
            </div>

            <div class="col-md-10">
                <div class="alphabet-nav" id="alphabetNav">
                    <!-- Alphabet navigation will be populated by JavaScript -->
                </div>

                <div class="song-table-container">
                    <div id="loadingOverlay" class="loading-overlay" style="display: none;">
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p>Loading songs...</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 custom-table">
                            <thead>
                                <tr>
                                    <th class="sortable" data-sort="name">
                                        Title <span class="sort-arrow">?</span>
                                    </th>
                                    <th class="sortable" data-sort="artist">
                                        Artist <span class="sort-arrow">?</span>
                                    </th>
                                    <th class="sortable" data-sort="genre">
                                        MainGenre<span class="sort-arrow">?</span>
                                    </th>
                                   
                                    <th class="sortable" data-sort="year">
                                        Year<span class="sort-arrow">?</span>
                                    </th>
                                 
                                    <th class="sortable" data-sort="artist_type">
                                        ArtistType<span class="sort-arrow">?</span>
                                    </th>
                                    <!-- <th>Actions</th> -->
                                </tr>
                            </thead>
                            <tbody id="songTableBody">
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Connecting to MySQL...</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>

    <script src="./assets/script.js"></script>
</body>

</html>