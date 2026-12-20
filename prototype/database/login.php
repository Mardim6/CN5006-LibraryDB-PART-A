<?php
session_start();
require_once 'db.php';

$message = "";

// Trexei mono an patithike to login (POST), oxi otan apla anoigei h selida //
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pairnei ta stoixeia, kovrei kenoys xarakthres //
    $login    = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $message = "Please enter your Email or your Username and password.";
    } else {
        // Etoimazei to query me ? gia na mhn mpei SQL injection
        $stmt = $conn->prepare(
            "SELECT u.user_id, u.username, u.password_hash, u.role_id, r.role_name
             FROM Users u
             LEFT JOIN Roles r ON u.role_id = r.role_id
             WHERE u.username = ? OR u.email = ?
             LIMIT 1"
        );

        // An xalasei to prepare (typo se pinaka, pesmeno DB klp)
        if (!$stmt) {
            $message = "Database error during login.";
        } else {
            // Bazei to $login sta dyo ? (ss = dyo strings) kai trexei
            $stmt->bind_param("ss", $login, $login);
            $stmt->execute();

            // Syndei tis sthles toy apotelesmatos me metablhtes
            $stmt->bind_result($userId, $dbUsername, $passwordHash, $roleId, $roleName);

            // Travaei th grammh kai tsekarei an tairiazei o kwdikos me to hash
            if ($stmt->fetch() && password_verify($password, $passwordHash)) {
                $stmt->close(); // Free the statement before redirecting

                // Allazei session id sto login gia asfaleia
                session_regenerate_id(true);

                // Krataei poios einai mesa gia tis epomenes selides
                $_SESSION['user_id']   = $userId;
                $_SESSION['username']  = $dbUsername;
                $_SESSION['role_id']   = $roleId;
                $_SESSION['role_name'] = $roleName;

                // Ton stelnei sto index kai stamataei edw
                header("Location: dashboard.php");
                exit;
            } else {
                // Idio mhnyma epitides gia na mhn deixnei an yparxei to account
                $stmt->close();
                $message = "Invalid username/email or password.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Log in</title>
<style>
body {
	margin: 0;
	padding: 24px;
	font-family: system-ui, sans-serif;
}
.login {
	max-width: 480px;
	margin: 150px auto;
	padding: 40px;
	border: 3px outset black;
	background-color: lightgrey;
	text-align: center;
}
form {
	display: flex;
	flex-direction: column;
	gap: 15px;
	text-align: left;
}
label {
	display: flex;
	flex-direction: column;
	gap: 5px;
	font-weight: bold;
}
input, select, button {
	padding: 8px;
	font-size: 1rem;
}
button {
	margin-top: 10px;
	cursor: pointer;
}
.links {
	display: flex;
	flex-wrap: wrap;
	justify-content: space-between;
	align-items: center;
	gap: 12px;
	margin-top: 20px;
}
</style>
</head>
<body>
		<!-- to login kai alla links -->
	<div class="login">
		<?php if (!empty($message)): ?>
			<p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
		<?php endif; ?>
		<form method="POST" action="">
			<label for="username">Email or Username:
				<input id="username" type="text" name="username" autocomplete="username" required>
			</label>
			<label for="password">Password:
				<input id="password" type="password" name="password" autocomplete="current-password" required>
			</label>
			<button type="submit">Log in</button>
		</form>
		<div class="links">
			<a href="register.php" class="register-link">Don't have an account? Register Now</a>
			<a href="index.php" class="index-link">Go Back</a>
		</div>
	</div>
</body>
</html>