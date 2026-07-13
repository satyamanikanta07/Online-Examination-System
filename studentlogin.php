<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "onineexamdb");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$error = "";
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM registration WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if ($row['password'] == $password) {

            $_SESSION['student_name'] = $row['fullName'];
            $_SESSION['student_email'] = $row['email'];

        } else {
            echo "<script>
                alert('Invalid Password!');
              </script>";
        }

    } else {
        echo "<script>
                alert('Invalid Email or Password!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-info bg-opacity-25">

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width: 380px;">

<?php if (!isset($_SESSION['student_email'])) { ?>
    <h3 class="text-center mb-3">Student Login</h3>

    <?php if ($error != "") { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button type="submit" name="login" class="btn btn-success w-100">
          Login
        </button>

    </form>

<?php } else { ?>
    <h4 class="text-center mb-3">
        Welcome <?php echo $_SESSION['student_name']; ?>
    </h4>

    <h5 class="text-center mb-3">Instructions</h5>

    <ul>
        <li>Read each question carefully.</li>
        <li>Do not refresh the page during the test.</li>
        <li>Don't tab shift while writing the exam.</li>
        <li>Submit before time runs out.</li>
    </ul>

    <a href="test.html" class="btn btn-primary w-100 mt-3">
        Take Test
    </a>

    <a href="logout.php" class="btn btn-danger w-100 mt-2">
        Logout
    </a>

<?php } ?>

  </div>
</div>

</body>
</html>