<?php  session_start(); 
 if (!isset($_SESSION['student_id'])) {
     header("Location: login.php");
     exit(); 
 }  
include "db_connect.php";  
$id = $_SESSION['student_id'];  
$sql = "SELECT * FROM students WHERE student_id = ?";  
$stmt = mysqli_prepare($conn, $sql); 
mysqli_stmt_bind_param($stmt, "i", $id); 
mysqli_stmt_execute($stmt);  
$result = mysqli_stmt_get_result($stmt); 
$student = mysqli_fetch_assoc($result);  
if (!$student) {
     die("Student not found."); 
    }
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<style>
    body {
    background-color: red !important;
    font-family: Arial, sans-serif;
}

.form-container {
    width: 400px;
    max-width: 90%;
    margin: 70px auto;
    padding: 35px;
    background-color: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    text-align: center;
}

.form-container h2 {
    color: #172554;
    margin-bottom: 25px;
}

.form-container input {
    width: 100%;
    padding: 13px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.form-container button {
    width: 100%;
    padding: 13px;
    background-color: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.dashboard {
    width: 80%;
    margin: 80px auto;
    padding: 40px;
    background-color: white;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.dashboard h1 {
    color: #172554;
}

.dashboard-links a {
    display: inline-block;
    background-color: #2563eb;
    color: white;
    padding: 12px 20px;
    margin: 10px;
    border-radius: 5px;
    text-decoration: none;
}
   </style>
</head>
<body>
<div class="form-container">
<h2>My Profile</h2>
<p><strong>Name:</strong>
    <?php echo htmlspecialchars($student['name']); ?>
</p>
<p><strong>Email:</strong>
    <?php echo htmlspecialchars($student['email']); ?>
</p>
<p><strong>Username:</strong>
    <?php echo htmlspecialchars($student['username']); ?>
</p>
<br>
<a href="edit_profile.php">Edit Profile</a>
<br><br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
