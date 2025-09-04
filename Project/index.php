<!DOCTYPE html>
<html lang="en">
<head>
    <title>Club Management</title>
</head>
<body>
<h1>Student and Club Management System</h1>

<h2>Add Student</h2>
<form action="handle.php" method="post">
    <input type="text" name="first_name" placeholder="First Name">
    <input type="text" name="last_name" placeholder="Last Name">
    <input type="number" name="student_id" placeholder="ID">
    <input type="number" name="year" placeholder="Year of Study">
    <input type="text" name="program" placeholder="Program">
    <button type="submit">Add</button>
</form>
<form action="viewStudent.php">
    <button type="submit">View Table</button>
</form>

<h2>Add Club</h2>
<form action="addClub.php" method="post">
    <input type="number" name="club_id" placeholder="Club ID">
    <input type="text" name="name" placeholder="Club Name">
    <input type="number" name="president_id" placeholder="Club President ID">
    <button type="submit">Add</button>
</form>
<form action="viewClub.php">
    <button type="submit">View Table</button>
</form>

<h2>Add Event</h2>
<form action="addEvent.php" method="post">
    <input type="number" name="event_id" placeholder="Event ID">
    <input type="text" name="name" placeholder="Event Name">
    <input type="date" name="date" placeholder="Event Date">
    <input type="text" name="location" placeholder="Location">
    <input type="number" name="club_id" placeholder="Club ID">
    <button type="submit">Add</button>
</form>
<form action="viewEvent.php">
    <button type="submit">View Table</button>
</form>

<h2>Item Booking</h2>
<form action="addBooking.php" method="post">
    <input type="number" name="event_id" placeholder="Event ID">
    <input type="number" name="item_id" placeholder="Item ID">
    <input type="time" name="time" placeholder="Time">
    <input type="date" name="date" placeholder="Date">
    <button type="submit">Add</button>
</form>
<form action="viewBooking.php">
    <button type="submit">View Table</button>
</form>

<h2>Event Application</h2>
<form action="register.php" method="post">
    <input type="number" name="stu_id" placeholder="Student ID">
    <input type="number" name="eve_id" placeholder="Event ID">
    <input type="date" name="date" placeholder="Date">
    <button type="submit">Add</button>
</form>
<form action="viewRegister.php">
    <button type="submit">View Table</button>
</form>
</body>
</html>