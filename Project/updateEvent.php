<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST["event_id"];
    $name = $_POST["name"];
    $date = $_POST["date"];
    $location = $_POST["location"];
    $club_id = $_POST["club_id"];

    try {

        $query = "UPDATE events SET name=:name, date=:date, location=:location, club_id=:club_id WHERE event_id=:id;";
        $stmt = $pdo->prepare($query);

        $stmt->execute([$event_id, $name, $date, $location, $club_id]);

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


