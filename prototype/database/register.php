<!DOCTYPE html>
<?php
	session_start();
	require_once 'db.php';
	
	$message = "";
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST'){
		
		$username  = trim($_POST['username'] ?? '');
		$email     = trim($_POST['email'] ?? '');
		$password  = $_POST['password_hash'] ?? '';
		$role_name = trim($_POST['role_name'] ?? '');
		$reg_code  = trim($_POST['reg_code'] ?? '');
		
		$message = "";
			//checks//
		if (
			$username === '' ||
			$email === '' ||
			$password === '' ||
			$role_name === '' ||
			$reg_code === '') {
		$message = "Please fill all the text.";
			//checks an to email einai swsto shnfona me thn php//
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
			//prepei o registration code na einai idios me ton rolo sou oste na mhn mporoun na dialegoun oti theloun h allh//
    } elseif (
		!(
			($role_name === 'Member' && $reg_code === 'MEMB2026') || 
			($role_name === 'Librarian' && $reg_code === 'LIBR2026')
		)
	) {
		$message = "Invalid Registration Code, Requires the correct Code for the Role.";
	} else {
		$stmt = $conn->prepare("SELECT user_id FROM Users WHERE username = ? OR email = ? LIMIT 1");
		if (!$stmt) {
			$message = "Database Error.";
		} else {
			$stmt->bind_param("ss", $username, $email);
			$stmt->execute();
			$stmt->store_result();
			// An to onoma h to email einai idia me allon user den tha ektelethei //
			if ($stmt->num_rows > 0) {
				$message = "Username or email is already registered.";
				$stmt->close();
			} else {
				$stmt->close();
				
				// bazei sthn DB ena arithmo ston role_id
				$roleStmt = $conn->prepare("SELECT role_id FROM Roles WHERE role_name = ? LIMIT 1");
				$roleId = null;
				if ($roleStmt) {
					$roleStmt->bind_param("s", $role_name);
					$roleStmt->execute();
					$roleStmt->bind_result($roleId);
					if (!$roleStmt->fetch()) {
						$roleId = null;
					}
					$roleStmt->close();
				}
				
				if ($roleId === null) {
					$message = "Selected role was not found in the database.";
				} else {
					// KANEI HASH ton password can insert ston userss //
					$passwordHash = password_hash($password, PASSWORD_DEFAULT);
					$insertStmt = $conn->prepare(
						"INSERT INTO Users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)"
					);
					if (!$insertStmt) {
						$message = "Database error during registration.";
					} else {
						$insertStmt->bind_param("sssi", $username, $email, $passwordHash, $roleId);
						if ($insertStmt->execute()) {
							$message = "Registration is successful! You can now log in now.";
						} else {
							$message = "Couldn't complete registration.";
						}
						$insertStmt->close();
						}
					}
				}
			}
		}
	}
?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Register</title>
<style>
body {
	margin: 0;
	padding: 24px;
	font-family: system-ui, sans-serif;
}
.registry {
	max-width: 480px;
	margin: 100px auto;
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
	justify-content: space-between;
	align-items: center;
	margin-top: 20px;
}
</style>
</head>
<body>
		<!-- Edw einai to register, me ola thn form, links kai ta buttons -->
	<div class="registry">
		<?php if ($message !== ""): ?>
			<p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
		<?php endif; ?>
		<form method="POST" action="">
			<label>Username:
				<input type="text" name="username" required>
			</label>
			<label>Email:
				<input type="email" name="email" required>
			</label>
			<label>Password:
				<input type="password" name="password_hash" required>
			</label>
			<label>Role:
				<select name="role_name" required>
					<option value="Member">Member</option>
					<option value="Librarian">Librarian</option>
				</select>
			</label>
			<label>Register Code:
				<input type="text" name="reg_code" required>
			</label>
			<button type="submit">Register</button>
		</form>
		<div class="links">
			<a href="login.php" class="login">Already have an account? Login</a>
			<a href="index.php" class="index">Go Back</a>
		</div>
	</div>
</body>
</html>