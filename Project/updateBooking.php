<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST["event_id"];
    $item_id = $_POST["item_id"];
    $time = $_POST["time"];
    $date = $_POST["date"];

    try {

        $query = "UPDATE booking SET Item_ID=:item_id, Time=:time, Date=:date WHERE Event_ID=:event_id";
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


