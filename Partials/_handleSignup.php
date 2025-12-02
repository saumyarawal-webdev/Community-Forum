<?php
$showError = "false";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    include '_dbconnect.php';
    $username=$_POST['signupuser'];
    $user_email = $_POST['signupEmail'];
    $pass = $_POST['signupPassword'];
    $cpass = $_POST['signupcPassword'];

    // Check whether username already exists.
    $existsql = "SELECT * FROM `users` WHERE user_email = '$user_email' OR user_name = '$username'";

    $result = mysqli_query($conn, $existsql);
    
    if (!$result) {
        die("Error: " . mysqli_error($conn));
    }

    $numRows = mysqli_num_rows($result);
    if ($numRows > 0) {
        $showError = "Email or Username already exists.";
        header("Location: /Forum/index.php?signupsuccess=false&error=$showError");
            exit();
    } else {
        if ($pass == $cpass) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO `users` (`user_name`,`user_email`, `user_pass`, `timestamp`) VALUES ('$username','$user_email', '$hash', current_timestamp())";
            $result = mysqli_query($conn, $sql);

            if (!$result) {
                die("Error: " . mysqli_error($conn));
            }

            $showAlert = true;
            header("Location: /Forum/index.php?signupsuccess=true");
            exit();
        } else {
            $showError = "Passwords do not match.";
            header("Location: /Forum/index.php?signupsuccess=false&error=$showError");
            exit();
        }
    }
}
?>
