<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
	// tetio einai mono gia sigikrimenous rolous opos (Librarian)
if (!isset($_SESSION['role_name']) || $_SESSION['role_name'] !== 'Librarian') {
    http_response_code(403);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head><body><p>Forbidden Action</p></body></html>';
    exit;
}
?>
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php require_once 'header.php'; ?>
<main>
    <h2>Manage</h2>
    <p>To bazoume sto 2o meros.</p>
</main>
</body>
</html>