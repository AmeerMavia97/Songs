<?php

// music_api.php

require_once 'vendor/autoload.php';

require_once 'models/Songs.php';

header('Content-Type: application/json');

header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: GET, POST');

header('Access-Control-Allow-Headers: Content-Type');





try {



    $genres = Song::getGenres();

    $years = Song::getYears();

    $artistTypes = Song::getArtistTypes();

    echo json_encode([

        'success' => true,

        'data' => [

            'genres' => $genres,

            'years' => $years,

            'artistTypes' => $artistTypes,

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

