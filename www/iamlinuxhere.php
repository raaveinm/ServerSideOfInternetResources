<?php
header('Content-Type: text/html; charset=utf-8');

$whoami_output = shell_exec('whoami');
$id_output = shell_exec('id');
$ps_output = shell_exec('ps aux');
$ls_output = shell_exec('ls ' . __DIR__);

function format_output($title, $command, $output): void {
    echo '<div class="card">';
    echo '<h2>' . htmlspecialchars($title) . '</h2>';
    echo '<p class="command-line">$ ' . htmlspecialchars($command) . '</p>';
    echo '<pre>' . htmlspecialchars(trim($output)) . '</pre>';
    echo '</div>';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Server Administrator Panel</title>
    <link rel="stylesheet" href="iamlinux.css">
</head>
<body>
<div class="container">
    <h1>Server Information Panel</h1>
    <p class="subtitle">Displaying data obtained using Unix commands</p>

    <div class="security-warning">
        <strong>Warning:</strong> This page reveals potentially sensitive information about the server's configuration. Never deploy such tools in a publicly accessible environment.
    </div>

    <?php
    format_output('Current user', 'whoami', $whoami_output);
    format_output('User ID (UID, GID)', 'id', $id_output);
    format_output('Running processes', 'ps aux', $ps_output);
    format_output('Contents of the current directory', 'ls', $ls_output);
    ?>

    <div class="footer">
        Page generated: <?php echo date('Y-m-d H:i:s T'); ?>
    </div>
</div>
</body>
</html>