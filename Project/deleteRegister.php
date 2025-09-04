<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $stu_id = $_POST["stu_id"];
    $eve_id = $_POST["eve_id"];

    try {

        $query = "DELETE FROM REGISTERS_FOR WHERE stu_ID = :stu_id AND eve_ID = :eve_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":stu_id", $stu_id, PDO::PARAM_INT);
        $stmt->bindParam(":eve_id", $eve_id, PDO::PARAM_INT);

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

