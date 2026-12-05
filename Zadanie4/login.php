<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: panel.php');
    exit;
}

$error = '';
$loginValue = $_COOKIE['remembered_login'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($login === 'admin' && $password === '1234') {
        session_regenerate_id(true);
        $_SESSION['user'] = $login;

        if ($remember) {
            setcookie('remembered_login', $login, [
                'expires'  => time() + 7 * 24 * 60 * 60,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            setcookie('remembered_login', '', time() - 3600, '/');
        }

        header('Location: panel.php');
        exit;
    }

    $error = 'Nieprawidłowy login lub hasło.';
    $loginValue = $login;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
</head>
<body>
    <h1>Logowanie</h1>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <p>
            <label for="login">Login:</label><br>
            <input type="text" id="login" name="login"
                   value="<?= htmlspecialchars($loginValue) ?>" required>
        </p>
        <p>
            <label for="password">Hasło:</label><br>
            <input type="password" id="password" name="password" required>
        </p>
        <p>
            <label>
                <input type="checkbox" name="remember"
                       <?= $loginValue !== '' && isset($_COOKIE['remembered_login']) ? 'checked' : '' ?>>
                Zapamiętaj mnie
            </label>
        </p>
        <button type="submit">Zaloguj</button>
    </form>
</body>
</html>
