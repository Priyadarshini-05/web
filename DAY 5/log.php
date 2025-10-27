<?php
// Start session
session_start();

// Check if user is already logged in, redirect to dashboard if true
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: history.php");
    exit;
}

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$database = "history";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input
    $email = $_POST['email'];
    $password = $_POST['password'];
    $number = $_POST['number'];

    // Query to check user credentials
    $sql = "SELECT * FROM data WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // User exists and credentials match
        // Set session variables
        $_SESSION['loggedin'] = true;
        $_SESSION['email'] = $email;

        // Redirect to dashboard
        header("Location: history.php");
        exit;
    } else {
        // User does not exist or credentials do not match
        $error = "Invalid username or password";
    }
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Login</title>
    <head>
      <title>Bootstrap 5 Example</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    
    
    
    <div class="container-fluid p-5 bg-dark text-white text-center">
      <h1>BATTLE FIELD </h1>
      <p>“For the best return on your money, pour your purse into your head.”</p> 
    </div>
    </head>
</head>
<style>
  body{
    background-image: url("br.png");
  }
</style>
<style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    }
     .dropdown {
        display: flex; 
        justify-content: Center;
        margin-top: 100px;
        list-style-type: none;
  }
  a {
    display: block;
    width: 250px;
    background-color: black;
    color:white;
    padding: 5px 0;
    font-size: 1.2rem;
    text-decoration: none;
    text-align: center;
  }
  a:hover{
    background-color: skyblue;
  }
  .Home{
    list-style-type: none;
    display: none;
  }
  .dropdown li:nth-child(1):hover .Home {
    display: block;
  }
  .footer {
   position: fixed;
   left: 0;
   bottom: 0;
   width: 100%;
   background-color:black;
   color: white;
   text-align: center;
  }


</style>
</head>
<body >
  <div class="container">
    <ul class="dropdown">
      <li><a href="index.html">Home</a>
        <li><a href="history.html">History</a></li>
      <li><a href="log.html">Login</a></li>
      <li><a href="sign.html">Sign in</a></li>
      <li><a href="contact.html">Contact</a></li>
    <li><a href="index.html">Back</a></li>
      
      
    </ul>
<body>
        <div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h3>Login</h3>
                </div>
                <div class="card-body">
                    <form >
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" class="form-control" id="email" placeholder="enter email">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" placeholder="password">
                        </div>
                        <div class="form-group">
                            <label for="number">Number</label>
                            <input type="number" class="form-control" id="number" placeholder="number"><br>
                        </div>
                         <button type="submit" class="btn btn-primary btn-block">Login</button>
                        <button type="reset" class="btn btn-primary btn-block">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="footer">
  <p>@2022 CONTACT US ON OUR SOCIAL MEDIA PAGES FOR MORE INFORMATION </p>
</div>
</body>
</html>








    
</body>
</html>