<?php
session_start();

// Simulate a database with a session (for demonstration only)
if (!isset($_SESSION['grid_password'])) {
    $_SESSION['grid_password'] = null;
}

function render_grid($name) {
    $html = '<table border="1" cellpadding="10" id="'.$name.'_grid">';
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

// Handle registration
if (isset($_POST['register'])) {
    $sequence = $_POST['grid_sequence'];
    $_SESSION['grid_password'] = $sequence;
    $msg = "Registration successful!";
}

// Handle login
if (isset($_POST['login'])) {
    $sequence = $_POST['grid_sequence'];
    if ($sequence === $_SESSION['grid_password']) {
        $msg = "Login successful!";
    } else {
        $msg = "Login failed! Incorrect grid sequence.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Graphical Grid Password Authentication</title>
    <style>
        table { border-collapse: collapse; margin: 10px 0; }
        .grid-cell { width: 40px; height: 40px; cursor: pointer; text-align: center; background: #f8f8f8; }
        .selected { background: #4caf50; color: white; }
    </style>
</head>
<body>
    <h2>Graphical Grid Password Authentication System</h2>
    <?php if (isset($msg)) echo "<p><b>$msg</b></p>"; ?>

    <h3>Register</h3>
    <form method="post" onsubmit="return setGridSeq('register')">
        <?php echo render_grid("register"); ?>
        <input type="hidden" id="register_sequence" name="grid_sequence">
        <button type="submit" name="register">Register</button>
    </form>

    <h3>Login</h3>
    <form method="post" onsubmit="return setGridSeq('login')">
        <?php echo render_grid("login"); ?>
        <input type="hidden" id="login_sequence" name="grid_sequence">
        <button type="submit" name="login">Login</button>
    </form>

    <script>
        // Handle cell selection
        function setupGrid(gridName) {
            let selected = [];
            document.querySelectorAll('#' + gridName + '_grid .grid-cell').forEach(cell => {
                cell.onclick = function() {
                    let cellId = cell.getAttribute('data-cell');
                    if (!selected.includes(cellId)) {
                        selected.push(cellId);
                        cell.classList.add('selected');
                    }
                }
            });
            // Store selection for form submission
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

        // Set up both grids
        setupGrid('register');
        setupGrid('login');
    </script>
</body>
</html>