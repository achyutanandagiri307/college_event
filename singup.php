\<?php include "db_connect.php";  $message = ""; 
 if (isset($_POST['signup'])){
     $name = trim($_POST['name']);    
     $email = trim($_POST['email']);     
     $username = trim($_POST['username']);     
     $password = $_POST['password'];      
     if ($name == "" || $email == "" || $username == "" || $password == "") {         
        $message = "All fields are required!";     
    } 
    else {          
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);          
        $sql = "INSERT INTO students (name, email, username, password)                 
        VALUES (?, ?, ?, ?)";          
        $stmt = mysqli_prepare($conn, $sql);          
        mysqli_stmt_bind_param($stmt, "ssss",$name, $email, $username, $hashed_password);
          if (mysqli_stmt_execute($stmt)) {             
            header("Location: login.php");             
            exit();         
        } 
        else {             
            $message = "Email or username already exists!";         
        }     
    }
}
?>

<!DOCTYPE html>

<html>
<head>
   <title>Student Signup\</title>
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
<h2>Student Registration</h2>

<p class="message">
    <?php echo htmlspecialchars($message); ?>
</p>

<form method="POST">

    <input type="text" name="name"
           placeholder="Enter Full Name" required>

    <input type="email" name="email"
           placeholder="Enter Email" required>

    <input type="text" name="username"
           placeholder="Enter Username" required>

    <input type="password" name="password"
           placeholder="Enter Password" required>

    <button type="submit" name="signup">
        Create Account
    </button>

</form>

<p>Already have an account?
    <a href="login.php">Login Here</a>
</p>

<a href="index.html">Back to Home</a>

</div>

</body>
</html>
