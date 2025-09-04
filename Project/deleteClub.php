<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_id = $_POST["club_id"];

    try {

        $query = "DELETE FROM clubs WHERE club_id = :club_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":club_id", $club_id, PDO::PARAM_INT);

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
