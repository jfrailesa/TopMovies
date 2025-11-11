<?php

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize movie list if not already set
if (!isset($_SESSION['movies'])) {
    $_SESSION['movies'] = [
        ['name' => 'Superman', 'isan' => '12345678', 'year' => 1948, 'score' => 4],
        ['name' => 'Superman', 'isan' => '87654321', 'year' => 1978, 'score' => 5],
        ['name' => 'Batman vs. Superman', 'isan' => '11112222', 'year' => 2016, 'score' => 3],
        ['name' => 'Superman & Lois', 'isan' => '33334444', 'year' => 2021, 'score' => 4],
    ];
}

/**
 * Normalize a string: remove accents, make lowercase
 */
function normalize($string) {
    $string = strtolower($string);
    $string = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    return preg_replace('/[^a-z0-9\s]/', '', $string);
}

/**
 * Find movie index by ISAN number
 */
function find_movie_by_isan($isan) {
    foreach ($_SESSION['movies'] as $i => $movie) {
        if ($movie['isan'] === $isan) {
            return $i;
        }
    }
    return -1;
}

/**
 * Find movies by (partial) name (case and accent insensitive)
 */
function find_movies_by_name($name) {
    $nameNorm = normalize($name);
    $results = [];
    foreach ($_SESSION['movies'] as $movie) {
        if (strpos(normalize($movie['name']), $nameNorm) !== false) {
            $results[] = $movie;
        }
    }
    return $results;
}

