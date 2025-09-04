<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $stu_id = $_POST["stu_id"];
    $eve_id = $_POST["eve_id"];
    $date = $_POST["date"];

    try {

        $query = "UPDATE REGISTERS_FOR SET Eve_ID=:eve_id, Date=:date WHERE stu_id=:stu_id;";
        $stmt = $pdo->prepare($query);

        $stmt->execute([$stu_id, $eve_id, $date]);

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


