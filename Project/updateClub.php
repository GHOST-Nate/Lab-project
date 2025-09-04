<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_id = $_POST["club_id"];
    $name = $_POST["name"];
    $president_id = $_POST["president_id"];

    try {

        $query = "UPDATE clubs SET name=:name, president_id=:president_id WHERE club_id=:id;";
        $stmt = $pdo->prepare($query);

        $stmt->execute([$club_id, $name, $president_id]);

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


