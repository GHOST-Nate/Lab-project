<?php
require("testing.php");

global $pdo;
$result=$pdo->query("SELECT events.name as event, equipment.name as equipment, booking.time, booking.date
FROM Booking
INNER JOIN events ON booking.event_id = events.Event_ID 
INNER JOIN equipment ON booking.item_id = equipment.item_code;");

$all=$result->fetchAll();
$col=$all[0];

$columns=array();

echo "<pre>";
foreach($col as $key=>$value)
{
    if(is_string($key))
    {
        $columns[]=$key;
    }
}
echo "<table border='1'>";
foreach($columns as $value)
{
    echo "<th>$value</th> " ;
}

for($x=0;$x<count($all);$x++){
    echo "<tr>";
    for($y=0;$y<count($columns);$y++)
    {
        echo "<td>".$all[$x][$y]."</td>";
    }
    echo "</tr>";
}