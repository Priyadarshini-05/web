<?php
  // Include server.php for database connection and other server-side operations
  include('server.php');
  
  // Function to check if a user already exists in the database
  function userExists($conn, $email) {
      $sql = "SELECT * FROM data WHERE email='$email'";
      $result = $conn->query($sql);
      return $result->num_rows > 0;
  }
  
  // Function to get the number of registered users
  function getNumberOfUsers($conn) {
      $sql = "SELECT COUNT(*) as total FROM data";
      $result = $conn->query($sql);
      $data = $result->fetch_assoc();
      return $data['total'];
  }
  
  // Check if form is submitted
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Retrieve form data
      $email = $_POST['email'];
      $password = $_POST['password'];
      $number = $_POST['number'];
      
      
      // Check if all fields are filled
      if (empty($email) || empty($password) || empty($number)) {
          echo "All fields are required!";
      } else {
          // Check if user already exists
          if (userExists($conn, $email)) {
              echo "User already exists!";
          } else {
              // Prepare SQL statement to insert data into the database
              $sql = "INSERT INTO data ( email, password ,number) VALUES ( '$email', '$password','$number')";
  
              if ($conn->query($sql) === TRUE) {
                  echo "Successfully R";
              } else {
                  echo "Error: " . $sql . "<br>" . $conn->error;
              }
          }
      }
      
      //echo "Total registered users: " . getNumberOfUsers($con);
  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Sign in</title>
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



<style>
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
    padding: 10px 0;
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
</style>
</head>
<body >
  <div class="container">
    <ul class="dropdown">
      <li><a href="index.html">Home</a>
        <li><a href="history.html">History</a></li>
      <li><a href="login.html">Login</a></li>
      <li><a href="signup.html">Sign in</a></li>
      <li><a href="index.html">Back</a></li>
      <li><a href="contact.html">Contact</a></li>
    </ul>
<body>
        <div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h3>Sign in</h3>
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
                         <button type="submit" class="btn btn-primary btn-block">Sumbit</button>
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
