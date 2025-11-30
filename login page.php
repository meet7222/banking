<?php
if (isset($_POST["btnreg"])) {

    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "redbank";

    // Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get input values
    $Bank_Username = $_POST['Bank_Username'] ?? '';
    $Email_ID      = $_POST['Email_ID'] ?? '';
    $Employee_ID   = $_POST['Employee_ID'] ?? '';
    $Bank_Password = $_POST['Bank_Password'] ?? '';

    // Insert query using prepared statement
    $sql = "INSERT INTO `employs` 
            (`no`, `Bank_Username`, `Email_ID`, `Employee_ID`, `Bank_Password`) 
            VALUES (NULL, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $Bank_Username, $Email_ID, $Employee_ID, $Bank_Password);

    if (mysqli_stmt_execute($stmt)) {
        // Redirect after success
        header("Location: indix.php?msg=success");
        exit();
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
    

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bank Login</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/TextPlugin.min.js"></script>

  <style>
    body, html {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #ffe6e6;
    }
    .login-container {
      width: 300px;
      margin: 100px auto;
      padding: 20px;
      background: #fff;
      border: 2px solid red;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
    }
    input, button {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
    }
    button {
      background-color: red;
      color: white;
      border: none;
      cursor: pointer;
      transition: 0.3s;
      border-radius: 5px;
      font-weight: bold;
    }
    button:hover {
      transform: scale(1.05);
      background: darkred;
    }
    #login-msg {
      font-size: 18px;
      color: green;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <div id="login-page" class="login-container">
    <h2>Bank Login</h2>
    <form method="post" action="" onsubmit="return login();">

      <input type="text" placeholder="Bank Username" name="Bank_Username" id="user" autocomplete="off">
      <input type="email" placeholder="Email ID" name="Email_ID" id="email" autocomplete="off">
      <input type="tel" placeholder="Employee ID" name="Employee_ID" id="empid" autocomplete="off">
      <input type="password" placeholder="Bank Password" name="Bank_Password" id="pass" autocomplete="new-password">

      <!-- REGISTER + LOGIN BUTTON -->
      <button type="submit" name="btnreg"> Login</button>
    </form>

    <div id="login-msg"></div>
  </div>

  <script>
    gsap.registerPlugin(TextPlugin);

    window.onload = () => {
      document.getElementById("user").value = "";
      document.getElementById("email").value = "";
      document.getElementById("empid").value = "";
      document.getElementById("pass").value = "";

      gsap.from(".login-container", {duration: 1.5, y: -1000, ease: "bounce.out"});
      gsap.from("input", {opacity: 0, y: -1000, stagger: 0.2, duration: 2.5, ease: "bounce.out"});
      gsap.from("h2", {opacity: 0, y: -1000, duration: 3, ease: "bounce.out"});
    };

    function login() {
      const user = document.getElementById("user").value.trim();
      const email = document.getElementById("email").value.trim();
      const empid = document.getElementById("empid").value.trim();
      const pass = document.getElementById("pass").value.trim();

      
      if (!user || !email || !empid || !pass) {
        alert("⚠️ Please fill in all fields.");
        return false; 
      }

      if (user === "REDBANK@2007" && pass === "2007") {
        gsap.to("#login-msg", {
          text: "🎉 You are successfully logged in!",
          duration: 0.5,
          ease: "power1.out"
        });

        gsap.to(".login-container", {
          scale: 0.8,
          opacity: 0,
          duration: 1.5,
          delay: 1,
          onComplete: () => {
            window.location.href = "indix.php?user=" + encodeURIComponent(user);
          }
        });

        return false;
      }

      return true;
    }
  </script>
</body>
</html>
