<?php
include "db-conn.php";
$state = $_POST['state'];
$date_in = $_POST['date_in'];
$date_out = $_POST['date_out'];
$rooms = $_POST['rooms'];
$guests = $_POST['guests'];
?>
<?php include "templates/header.php"; ?>
<h1>Results for <?php echo htmlspecialchars($state); ?></h1>

<form action="results.php" method="post">
    <label for="city">Select your city:</label>
    <select name="city" id="city">
        <?php
        $statment = $pdo->prepare("SELECT cities.city_name FROM cities JOIN states ON cities.state_id = states.state_id WHERE states.state_name = :state");
        $statment->bindParam(':state', $state);
        $statment->execute();
        $cities = $statment->fetchAll(PDO::FETCH_ASSOC);
        foreach($cities as $city): ?>
            <option value="<?php echo htmlspecialchars($city['city_name']); ?>">
                <?php echo htmlspecialchars($city['city_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>
    <label for="owner_frist_name">Owner Name:</label>
    <input type="text" id="owner_frist_name" name="owner_first_name" required>
    <br>
    <label for="owner_last_name">Owner Last Name:</label>
    <input type="text" id="owner_last_name" name="owner_last_name" required>
    <br>
    <label for="rooms">Number of rooms:</label>
    <input type="number" id="rooms" name="rooms" min="1" required>
    <br>
    <label for="guests">Number of guests:</label>
    <input type="number" id="guests" name="guests" min="1" required>
    <br>
    <input type="submit" value="Search Bookings">
</form>


<?php include "templates/footer.php"; ?>