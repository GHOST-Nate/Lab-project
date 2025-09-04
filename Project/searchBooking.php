<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_search = $_POST["booking_search"];

    try {

        $query = "SELECT * FROM Booking WHERE Event_ID=:booking_search;";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(":booking_search", $booking_search);

        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pdo = null;
        $stmt = null;

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
}
else{
    header("Location: searchIndex.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student and Club Management System</title>
</head>
<body>

<section>
    <h3>Search results:</h3>

    <?php

    if(empty($result)) {
        echo "<div>";
        echo "<p>No results found.</p>";
        echo "</div>";
    }
    else {
        foreach($result as $row) {
            echo "<div>";
            echo "<h4>" . htmlspecialchars($row["Event_ID"]) . "</h4>";
            echo "<p>" . htmlspecialchars($row["Item_ID"]) . "</p>";
            echo "<p>" . htmlspecialchars($row["Time"]) . "</p>";
            echo "<p>" . htmlspecialchars($row["Date"]) . "</p>";
            echo "</div>";
        }
    }
    ?>
</section>
</body>
</html>



