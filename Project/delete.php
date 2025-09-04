<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];

    try {

        $query = "DELETE FROM student WHERE student_id = :student_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":student_id", $student_id, PDO::PARAM_INT);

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
