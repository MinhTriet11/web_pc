<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// require_once 'app/templates/client/layout/header.php';
require_once 'bootstrap.php';
$app = new App();

// require_once 'app/templates/client/layout/footer.php';
?>