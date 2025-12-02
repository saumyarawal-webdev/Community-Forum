<?php
include '_dbconnect.php';
$showError = "false";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
$email=$_POST['loginEmail'];
$pass=$_POST['loginPassword'];

$sql="SELECT * FROM `users` WHERE user_email='$email'";
$result=mysqli_query($conn,$sql);
$numRows = mysqli_num_rows($result);
    if ($numRows == 1) {
        $row=mysqli_fetch_assoc($result);
        $uname=$row['user_name'];
            if(password_verify($pass,$row['user_pass'])){
                session_start();    
                $_SESSION['loggedin']=true;
                $_SESSION['useremail']=$email;
                $_SESSION['username']=$uname;
                $_SESSION['uid']=$row['sno'];
                header("Location: /Forum/index.php");
                exit();
            }
            else{
                $showError="Incorrect credentials.";
                header("Location: /Forum/index.php?login=false&err=$showError");
            }
        
    }

}
?>