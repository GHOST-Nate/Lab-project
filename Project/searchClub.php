<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_search = $_POST["club_search"];

    try {

        $query = "SELECT * FROM Clubs WHERE Name=:club_search;";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(":club_search", $club_search);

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
            echo "<h4>" . htmlspecialchars($row["Club_ID"]) . "</h4>";
            echo "<p>" . htmlspecialchars($row["Name"]) . "</p>";
            echo "<p>" . htmlspecialchars($row["President_ID"]) . "</p>";
            echo "</div>";
        }
    }
    ?>
</section>
</body>
</html>

