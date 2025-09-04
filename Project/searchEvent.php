<?php
require("testing.php");

global $pdo;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_search = $_POST["event_search"];

    try {

        $query = "SELECT * FROM Events WHERE Name=:event_search;";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(":event_search", $event_search);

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
            echo "<h4>" . htmlspecialchars($row["Event_ID"]) . "</h4>";
            echo "<p>" . htmlspecialchars($row["Name"]) . "</p>";
            echo "<p>" . htmlspecialchars($row["Date"]) . "</p>";
            echo "<p>" . htmlspecialchars($row["Location"]) . "</p>";
            echo "<p>" . htmlspecialchars($row["Club_ID"]) . "</p>";
            echo "</div>";
        }
    }
    ?>
</section>
</body>
</html>


