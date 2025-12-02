<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="icon" type="image/x-icon" href="Partials/favicon.png">
    <link rel="stylesheet" href="style.css">
    <title>Codig Forum</title>
    <style>
    body {
        background-image: url('Partials/doodle1.png');
        background-repeat: repeat;
        background-position: center;
        overflow-x: hidden;
        /* background-size: cover; */
    }
    .container{
        min-height:700px;
    }
    
    </style>


</head>

<body>
    <?php include 'Partials/_header.php';?>
    <?php include 'Partials/_dbconnect.php';?>

    
    <!-- Search Results -->
    <div class="container bg-light py-4">
        <?php
        $method=$_SERVER['REQUEST_METHOD'];
        if($method=="POST"){
            $c_fname=$_POST['firstname'];
            $c_lname=$_POST['lastname'];
            $c_email=$_POST['f_email'];
            $c_subject=$_POST['subject'];

            $sql="INSERT INTO `fedback` (`first_name`,`last_name`,`f_email`,`f_subject`,`time_stamp`) VALUES('$c_fname','$c_lname','$c_email','$c_subject',current_timestamp());";
            $result=mysqli_query($conn,$sql);
            $res=true;
            if($res){
                echo '<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </symbol>
                <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                </symbol>
                <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                </symbol>
                </svg>';
                echo '<div class="alert alert-success alert-dismissible d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                <div>
                <strong>Success!</strong> You feedback has been added!
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
            }
        }

        ?>
    <h2 class="text-center">Contact Form</h2>
    <!-- form starts -->
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fname" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="fname" name="firstname"
                            placeholder="Your name.." required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lname" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lname" name="lastname"
                            placeholder="Your last name.." required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="country" class="form-label">Email</label>
                    <input type="email" class="form-control" id="f_email" name="f_email" required>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Leav a  comment : </label>
                    <textarea class="form-control" id="subject" name="subject" placeholder="Write something.."
                        style="height:200px" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
            <!-- form ends -->
            
    </div>
    
    <?php include 'Partials/_footer.php';?>
 
</body>

</html>