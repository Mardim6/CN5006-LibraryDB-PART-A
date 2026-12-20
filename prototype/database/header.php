<?php
	// Ksekinaei session mono an den yparxei hdh
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
	// Elegxos an syndethei o xrhsths kai poion rolo exei
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $_SESSION['username'] ?? '';
$roleName   = $_SESSION['role_name'] ?? '';
?>
 <!-- style gia to header -->
 <!-- to @media to brika online -->
<style> 

	@media (max-width: 768px) {
    header, nav {
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        height: auto;
        padding: 10px;
    }
}
	.the-header {
		display: flex;
		justify-content: space-between;
		align-items: center;
		background-color: #1e293b;
		color: #f8fafc;
		padding:  16px 32px;
		box-shadow: 0px 4px 6px rgba(0,0,0,0.5);
		font-family: system-ui, -apple-system, sans-serif;
	}
	.the-titlos {
		margin: 0;
		font-size: 2.25rem;
		text-decoration: underline;
		text-underline-offset: 6px;
		text-decoration-color: #38bdf8;
	}
	.navbar {
		display: flex;
		align-items: center;
		gap: 25px;
	}
	.user-stat {
		font-size: 0.9rem;
		color: #cbd5e1;
		background-color: rgba(255, 255, 255, 0.08);
		padding: 6px 12px;
		border-radius: 20px;
	}
		/* styles gia buttons */
	.nav-button {
		text-decoration: none;
		color: #f8fafc;
		background-color: #334155;
		padding: 8px 16px;
		border-radius: 12px;
		font-size: 1rem;
		font-weight: 500;
		 transition: background-color 0.5s ease;
	}
	.nav-button:hover {
		background-color: #5E6A7D;
	}
	.nav-button-register {
		background-color: #26ACEB;
	}
	.nav-button-register:hover {
		background-color: #54CDFF;
	}
	.nav-button-manage {
		background-color: #158A80;
	}
	.nav-button-manage:hover {
		background-color: #21B8AB;
	}
	.nav-button-logout {
    background-color: #B01238;
	}
	.nav-button-logout:hover {
    background-color: #D90F42;
	}
	
</style>
<header  class="the-header">
    <h1 class="the-titlos">E-Library</h1>
    <nav class="navbar">
        <a href="index.php" class="nav-button">Home</a>
        <?php if ($isLoggedIn): ?>
			<!-- Emfanizetai mono otan o xrhsths exei kanei login -->
			<a href="dashboard.php" class="nav-button">Dashboard</a>
            <span class="user-stat">
                <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>
                <?php if ($roleName !== ''): ?>
                    (<?php echo htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8'); ?>)
                <?php endif; ?>
            </span>
            <?php if ($roleName === 'Librarian'): ?>
				<!-- EXTRA epilogh mono gia Librarian -->
                <a href="manage.php" class="nav-button nav-button-manage">Manage</a>
            <?php endif; ?>
            <a href="logout.php" class="nav-button nav-button-logout">Logout</a>
        <?php else: ?>
			<!-- kanonika otan eisai aposyndedemenos -->
            <a href="login.php" class="nav-button">Login</a>
            <a href="register.php" class="nav-button nav-button-register">Register</a>
        <?php endif; ?>
    </nav>
</header>