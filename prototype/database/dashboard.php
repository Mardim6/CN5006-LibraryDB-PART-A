<?php
	session_start();
	// koitaei and eisai syndemenos an oxi se petaei sto login page // 
	if (empty($_SESSION['user_id'])) {
		header("Location: login.php");
		exit;
	}
	
	$username = $_SESSION['username'] ?? '';
	$roleName = $_SESSION['role_name'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta charset="UTF-8">
	<title>Dashboard</title>
</head>
<body>
	<?php require_once 'header.php'; ?>
	
	<main>
        <h2>Dashboard</h2>
		<p>Welcome back, <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>!</p>
		
		<!-- AN eisai Member that sou bgalei to member menu, an eisai Librarian to librarian menu -->
		<?php if ($roleName === 'Member') { ?>
			<h3>Member Menu</h3>
			<ul>
				<li><a href="MEMB_books.php">Books (Under development)</a></li>
				<li><a href="MEMB_reservations.php">Reservations (Under development)</a></li>
				<li><a href="MEMB_loans.php">Loans (Under development)</a></li>
			</ul>
		<?php } elseif ($roleName === 'Librarian') { ?>
			<h3>Librarian Menu</h3>
			<ul>
				<li><a href="LIBR_books.php">Manage Books (Under development)</a></li>
				<li><a href="LIBR_reservations.php">Manage Reservations (Under development)</a></li>
				<li><a href="LIBR_loans.php">Manage Loans (Under development)</a></li>
			</ul>
		<?php } else { ?>
			<p>Role was NOT recognised.</p>
		<?php } ?>
    </main>
</body>
</html>