<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "OnineExamDB";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
	$checkStmt = $conn->prepare("SELECT id FROM Registration WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo "<script>
                alert('User already exists with this email!');
                window.location.href='registration.html';
              </script>";
        $checkStmt->close();
        exit();
    }

    $checkStmt->close();

    $stmt = $conn->prepare("INSERT INTO Registration (fullName, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $email, $password);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registration Successful!');
                window.location.href='studentlogin.php';
              </script>";
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
function validateRegister() {
  var name = document.regForm.fullname.value;
  var email = document.regForm.email.value;
  var password = document.regForm.password.value;
  var confirmPassword = document.regForm.confirmpassword.value;

  var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (name == "") {
    alert("Name can't be blank");
    return false;
  }

  if (!emailRegex.test(email)) {
    alert("Please enter a valid email address");
    return false;
  }

  if (password.length < 6) {
    alert("Password must be at least 6 characters");
    return false;
  }

  if (password != confirmPassword) {
    alert("Password and Confirm Password must match");
    return false;
  }

  return true;
}
</script>
</head>

<body class="bg-info bg-opacity-25">

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width: 400px;">
    <h3 class="text-center mb-3">Registration</h3>
    <form name="regForm" method="POST" action="" onsubmit="return validateRegister()">

      <input type="text" name="fullname" class="form-control mb-2" placeholder="Full Name" required>

      <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

      <input type="password" name="confirmpassword" class="form-control mb-3" placeholder="Confirm Password" required>

      <button type="submit" class="btn btn-success w-100">
        Register
      </button>

    </form>
  </div>
</div>

</body>
</html>