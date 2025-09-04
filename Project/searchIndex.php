<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student and Club Management System</title>
</head>
<body>
<h1>Student and Club Management System</h1>
<h2>Display Student Information</h2>
<form class="searchform" action="searchStudent.php" method="post">
    <label for="search">Enter First Name:</label>
    <input id="search" type="text" name="student_search" placeholder="Search...">
    <button type="submit">search</button>

</form>
<h2>Display Club Information</h2>
<form class="searchform" action="searchClub.php" method="post">
    <label for="search">Enter Club Name:</label>
    <input id="search" type="text" name="club_search" placeholder="Search...">
    <button type="submit">search</button>

</form>
<h2>Display Event Information</h2>
<form class="searchform" action="searchEvent.php" method="post">
    <label for="search">Enter Event Name:</label>
    <input id="search" type="text" name="event_search" placeholder="Search...">
    <button type="submit">search</button>

</form>
<h2>Display Booking Arrangement</h2>
<form class="searchform" action="searchBooking.php" method="post">
    <label for="search">Enter Event ID:</label>
    <input id="search" type="number" name="booking_search" placeholder="Search...">
    <button type="submit">search</button>
</body>
</html>
