<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student and Club Management System</title>
</head>
<body>
<h1>Student and Club Management System</h1>
<h2>Delete Student Information</h2>
<form action="delete.php" method="post">
    <input type="number" name="student_id" placeholder="Student ID">
    <button type="submit">Delete</button>
</form>
<form action="viewStudent.php">
    <button type="submit">View Table</button>
</form>

<h2>Delete Club</h2>
<form action="deleteClub.php" method="post">
    <input type="number" name="club_id" placeholder="Club ID">
    <button type="submit">Delete</button>
</form>
<form action="viewClub.php">
    <button type="submit">View Table</button>
</form>

<h2>Delete Event</h2>
<form action="deleteEvent.php" method="post">
    <input type="number" name="event_id" placeholder="Event ID">
    <button type="submit">Delete</button>
</form>
<form action="viewEvent.php">
    <button type="submit">View Table</button>
</form>

<h2>Delete Booking Record</h2>
<form action="deleteBooking.php" method="post">
    <input type="number" name="event_id" placeholder="Event ID">
    <input type="number" name="item_id" placeholder="Item ID">
    <button type="submit">Delete</button>
</form>
<form action="viewBooking.php">
    <button type="submit">View Table</button>
</form>

<h2>Student Unregistration</h2>
<form action="deleteRegister.php" method="post">
    <input type="number" name="stu_id" placeholder="Student ID">
    <input type="number" name="eve_id" placeholder="Event ID">
    <button type="submit">Delete</button>
</form>
<form action="viewRegister.php">
    <button type="submit">View Table</button>
</form>
</body>
</html>
