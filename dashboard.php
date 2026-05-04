<?php include "config.php"; ?>

<?php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<h2>Bienvenue <?php echo $_SESSION['user']; ?> 👋</h2>
<a href="logout.php">Logout</a>