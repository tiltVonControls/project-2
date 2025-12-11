<?php
include "db-conn.php";

?>
<?php include "templates/header.php"; ?>
<h1>Your Booking Details</h1>
<list>
    <li>City: <?php echo htmlspecialchars($_POST['city']); ?></li>
    <li>Owner First Name: <?php echo htmlspecialchars($_POST['owner_first_name']); ?></li>
    <li>Owner Last Name: <?php echo htmlspecialchars($_POST['owner_last_name']); ?></li>
    <li>Number of Rooms: <?php echo htmlspecialchars($_POST['rooms']); ?></li>
    <li>Number of Guests: <?php echo htmlspecialchars($_POST['guests']); ?></li>
</list>
<form action="confirm.php" method="post">
    <input type="submit" value="Confirm Booking">
<?php include "templates/footer.php"; ?>