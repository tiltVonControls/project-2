<?php
include "db-conn.php";
$statment = $pdo->prepare("SELECT * FROM states");
$statment->execute();
$states = $statment->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include "templates/header.php"; ?>
<h1>Bookings.why</h1>

<form action="book.php" method="post">
    <label for="state">Select your Provence:</label>
    <select name="state" id="state">
        <?php foreach($states as $state): ?>
            <option value="<?php echo htmlspecialchars($state['state_name']); ?>">
                <?php echo htmlspecialchars($state['state_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>
    <label for="date_in">Check in Date:</label>
    <input type="date" id="date_in" name="date_in" required>
    <br>
    <label for="date_out">Check out Date:</label>
    <input type="date" id="date_out" name="date_out" required>
    <br>

    <input type="submit" value="Submit">
</form>
<?php include "templates/footer.php"; ?>