<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_search = $_POST["student_search"];

    try {

        $query = "SELECT * FROM student WHERE First_Name=:student_search;";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(":student_search", $student_search);

        $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pdo = null;
        $stmt = null;

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
}
else{
    header("Location: searchIndex.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student and Club Management System</title>
</head>
<body>

<section>
    <h3>Search results:</h3>

    <?php

    if(empty($result)) {
    echo "<div>";
    echo "<p>No results found.</p>";
    echo "</div>";
    }
    else {
    foreach($result as $row) {
        echo "<div>";
        echo "<h4>" . htmlspecialchars($row["Student_ID"]) . "</h4>";
        echo "<p>" . htmlspecialchars($row["First_Name"]) . "</p>";
        echo "<p>" . htmlspecialchars($row["Last_Name"]) . "</p>";
        echo "<p>" . htmlspecialchars($row["Year"]) . "</p>";
        echo "<p>" . htmlspecialchars($row["Program"]) . "</p>";
        echo "</div>";
    }
    }
    ?>
    </section>
</body>
</html>
