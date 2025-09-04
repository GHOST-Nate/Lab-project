<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST["event_id"];

    try {

        $query = "DELETE FROM Events WHERE Event_ID = :event_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":event_id", $event_id, PDO::PARAM_INT);

        $stmt->execute();

        $pdo = null;
        $stmt = null;

        header("Location: deleteIndex.php");

        exit();
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
}
else{
    header("Location: deleteIndex.php");
}
