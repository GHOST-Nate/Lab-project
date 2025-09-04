<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST["event_id"];
    $item_id = $_POST["item_id"];
    $time = $_POST["time"];
    $date = $_POST["date"];

    try {

        $query = "INSERT INTO Booking (event_id, item_id, time, date) VALUES (?, ?, ?, ?);";
        $stmt = $pdo->prepare($query);

        $stmt->execute([$event_id, $item_id, $time, $date]);

        $pdo = null;
        $stmt = null;

        header("Location: index.php");

        exit();
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
}
else{
    header("Location: /index.php");
}

