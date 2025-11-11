<!-- main.php -->
<?php
session_start();
require_once 'movies.php';

$username = $_SESSION['username'] ?? null;
if (!$username) {
    header('Location: index.php');
    exit;
}

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $isan = trim($_POST['isan']);
    $year = trim($_POST['year']);
    $score = $_POST['score'] ?? '';

    // Remember form data
    $oldData = ['name' => $name, 'isan' => $isan, 'year' => $year, 'score' => $score];

    if ($name === '' && $isan === '') {
        $message = "Please enter at least the movie name or ISAN.";
    } elseif ($isan === '') {
        // Search by name
        $found = find_movies_by_name($name);
        if ($found) {
            $message = "<strong>Results for '$name':</strong><br>";
            foreach ($found as $m) {
                $message .= "{$m['name']} ({$m['year']})<br>";
            }
        } else {
            $message = "No movies found for '$name'.";
        }
    } else {
        // Has ISAN
        $isanExists = find_movie_by_isan($isan);

        if ($isanExists === -1) {
            // Add new movie
            if (strlen($isan) == 8 && $name && $year && $score !== '') {
                $_SESSION['movies'][] = [
                    'name' => $name,
                    'isan' => $isan,
                    'year' => (int)$year,
                    'score' => (int)$score
                ];
                $message = "Movie added ";
            } else {
                $message = "Invalid data or ISAN must be 8 digits.";
            }
        } else {
            // ISAN exists
            if ($name === '') {
                // Delete
                unset($_SESSION['movies'][$isanExists]);
                $_SESSION['movies'] = array_values($_SESSION['movies']);
                $message = "Movie deleted.";
            } else {
                // Update
                $_SESSION['movies'][$isanExists]['name'] = $name;
                $_SESSION['movies'][$isanExists]['score'] = (int)$score;
                $message = "Movie updated.";
            }
        }
    }
}

// Repopulate form with last entered values
$nameValue = htmlspecialchars($oldData['name'] ?? '');
$isanValue = htmlspecialchars($oldData['isan'] ?? '');
$yearValue = htmlspecialchars($oldData['year'] ?? '');
$scoreValue = htmlspecialchars($oldData['score'] ?? '');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($username) ?> movies</title>
</head>
<body>
    <h2><?= htmlspecialchars($username) ?> movies:</h2>

    <!-- Movie List -->
    <h3>Movie List</h3>
    <table border="1" cellpadding="5">
        <tr><th>Name</th><th>ISAN</th><th>Year</th><th>Score</th></tr>
        <?php foreach ($_SESSION['movies'] as $movie): ?>
            <tr>
                <td><?= htmlspecialchars($movie['name']) ?></td>
                <td><?= htmlspecialchars($movie['isan']) ?></td>
                <td><?= htmlspecialchars($movie['year']) ?></td>
                <td><?= htmlspecialchars($movie['score']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <!-- Form -->
    <h3>Add / Update / Delete / Search</h3>
    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $nameValue ?>"><br><br>

        <label>ISAN:</label>
        <input type="text" name="isan" value="<?= $isanValue ?>"><br><br>

        <label>Year:</label>
        <input type="number" name="year" value="<?= $yearValue ?>"><br><br>

        <label>Score:</label>
        <select name="score">
            <?php for ($i=0; $i<=5; $i++): ?>
                <option value="<?= $i ?>" <?= ($i == $scoreValue) ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select><br><br>

        <input type="submit" value="Send">
    </form>

    <p style="color:blue;"><?= $message ?></p>
</body>
</html>

