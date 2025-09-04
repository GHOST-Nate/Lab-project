<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $student_id = $_POST["student_id"];
    $year = $_POST["year"];
    $program = $_POST["program"];

    try {

        $query = "UPDATE student SET First_Name=:first_name, last_name=:last_name, year=:year, program=:program WHERE student_id=:student_id;";
        $stmt = $pdo->prepare($query);

        $stmt->execute([$first_name, $last_name, $student_id, $year, $program]);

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

