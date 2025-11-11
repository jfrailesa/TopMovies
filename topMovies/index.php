<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    if ($username !== '') {
        $_SESSION['username'] = $username;
        // Redirect to main page
        header('Location: main.php');
        exit;
    } else {
        $error = "Please enter your name.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Movies</title>
</head>
<body>
    <h2>Welcome!</h2>
    <form method="post" action="">
        <label>Your name: </label>
        <input type="text" name="username" value="<?= $_POST['username'] ?? '' ?>">
        <input type="submit" value="Enter">
    </form>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>

