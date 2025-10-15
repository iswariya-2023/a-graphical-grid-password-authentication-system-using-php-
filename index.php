<?php
session_start();

// Use a simple file to store user credentials (for demo; use a DB for production!)
define('GRID_PASS_FILE', __DIR__ . '/users.txt');

// Helper: Load stored user
function load_user() {
    if (!file_exists(GRID_PASS_FILE)) return null;
    $data = file_get_contents(GRID_PASS_FILE);
    $parts = explode('|', trim($data));
    return count($parts) === 2 ? ['username' => $parts[0], 'sequence' => $parts[1]] : null;
}

// Helper: Save user
function save_user($username, $sequence) {
    file_put_contents(GRID_PASS_FILE, "{$username}|{$sequence}");
}

// Handle registration
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $sequence = trim($_POST['grid_sequence']);
    if ($username && $sequence) {
        save_user($username, $sequence);
        $msg = "Registration successful! Please login below.";
    } else {
        $msg = "Please enter username and select at least one grid cell.";
    }
}

// Handle login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $sequence = trim($_POST['grid_sequence']);
    $user = load_user();
    if ($user && $username === $user['username'] && $sequence === $user['sequence']) {
        $_SESSION['authenticated'] = true;
        $msg = "Login successful! Welcome, $username.";
    } else {
        $msg = "Login failed! Incorrect username or grid sequence.";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Helper: Render grid
function render_grid($name) {
    $html = '<table class="grid" id="'.$name.'_grid">';
    for ($i = 0; $i < 3; $i++) {
        $html .= '<tr>';
        for ($j = 0; $j < 3; $j++) {
            $cell_id = $i . '-' . $j;
            $html .= '<td data-cell="'.$cell_id.'" class="grid-cell">'.$cell_id.'</td>';
        }
        $html .= '</tr>';
    }
    $html .= '</table>';
    return $html;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Graphical Grid Password Authentication</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 500px; margin: auto; }
        .grid { border-collapse: collapse; margin: 10px 0; }
        .grid-cell { width: 50px; height: 50px; cursor: pointer; text-align: center; border: 1px solid #888; background: #f8f8f8; font-size: 18px; }
        .selected { background: #4caf50 !important; color: #fff; }
        input[type="text"] { padding: 6px; width: 200px; }
        button { padding: 8px 18px; }
        .message { margin: 15px 0; color: #d32f2f; font-weight: bold; }
        .success { color: #388e3c; }
    </style>
</head>
<body>
<div class="container">
    <h2>Graphical Grid Password Authentication System</h2>
    <?php if (isset($msg)) echo '<div class="message '.((strpos($msg, 'successful')!==false)?'success':'').'">'.$msg.'</div>'; ?>

    <?php if (isset($_SESSION['authenticated']) && $_SESSION['authenticated']): ?>
        <p>You are logged in. <a href="?logout=1">Logout</a></p>
    <?php else: ?>
    <div style="display: flex; gap: 30px;">
        <!-- Registration -->
        <form method="post" id="registerForm" onsubmit="return setGridSeq('register')">
            <h3>Register</h3>
            <label>Username:<br><input type="text" name="username" required></label><br>
            <?php echo render_grid('register'); ?>
            <input type="hidden" id="register_sequence" name="grid_sequence">
            <button type="submit" name="register">Register</button>
        </form>

        <!-- Login -->
        <form method="post" id="loginForm" onsubmit="return setGridSeq('login')">
            <h3>Login</h3>
            <label>Username:<br><input type="text" name="username" required></label><br>
            <?php echo render_grid('login'); ?>
            <input type="hidden" id="login_sequence" name="grid_sequence">
            <button type="submit" name="login">Login</button>
        </form>
    </div>
    <?php endif; ?>
</div>
<script>
function setupGrid(gridName) {
    let selected = [];
    document.querySelectorAll('#' + gridName + '_grid .grid-cell').forEach(cell => {
        cell.onclick = function() {
            let cellId = cell.getAttribute('data-cell');
            if (selected.includes(cellId)) return;
            selected.push(cellId);
            cell.classList.add('selected');
        }
    });
    window[gridName + 'Selected'] = selected;
}
function setGridSeq(type) {
    let selected = window[type + 'Selected'];
    document.getElementById(type + '_sequence').value = selected.join(',');
    if (selected.length === 0) {
        alert('Please select at least one cell.');
        return false;
    }
    return true;
}
setupGrid('register');
setupGrid('login');
</script>
</body>
</html>