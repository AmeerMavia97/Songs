<?php


// music_api.php

require_once 'vendor/autoload.php';

require_once 'models/Songs.php';

header('Content-Type: application/json');

header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: GET, POST');

header('Access-Control-Allow-Headers: Content-Type');







try {



    // Get filters from request

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    $pageSize = isset($_GET['pageSize']) ? (int)$_GET['pageSize'] : 25;

    $search = $_GET['search'] ?? '';

    $year = $_GET['year'] ?? '';

    $artistType = $_GET['artistType'] ?? '';

    $letter = $_GET['letter'] ?? '';

    $sortField = $_GET['sortField'] ?? 'name';

    $sortDirection = $_GET['sortDirection'] ?? 'asc';

    $genre = $_GET['genre'] ?? '';

    // Build query

    $query = Song::search($search)

        ->filterByGenre($genre)

        ->filterByYear($year)

        ->filterByArtistType($artistType)

        ->filterByLetter($letter);





    $totalCount = $query->count();

    $totalPages = ceil($totalCount / $pageSize);

    $songs = $query->orderBy($sortField, $sortDirection)

        ->skip(($page - 1) * $pageSize)

        ->take($pageSize)

        ->get(['id', 'name', 'artist', 'genre', 'year', 'artist_type as artistType', 'sub_genre', 'year_type']);



    $totalPages = ceil($totalCount / $pageSize);



    echo json_encode([

        'success' => true,

        'songs' => $songs,

        'pagination' => [

            'currentPage' => $page,

            'pageSize' => $pageSize,

            'totalItems' => $totalCount,

            'totalPages' => $totalPages

        ],

        'filters' => [

            'search' => $search,

            'genre' => $genre,

            'year' => $year,

            'artistType' => $artistType,

            'letter' => $letter

        ]

    ]);

} catch (Exception $e) {

    error_log("MySQL Error: " . $e->getMessage());

    echo json_encode([

        'success' => false,

        'error' => 'Could not connect to database: ' . $e->getMessage(),

        'songs' => []

    ]);

}
