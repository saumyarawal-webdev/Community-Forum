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
    <title>Codig Forum</title>

    <link rel="stylesheet" href="style.css">

    <style>
    #lnk {
        color: blue;
        text-decoration: underline;
        cursor: pointer;
        /* Change mouse pointer to hand on hover */
        transition: color 0.3s;
        /* Add a smooth color transition */
    }

    /* Apply hover effect */
    #lnk:hover {
        color: #00008B;
        /* Change link color on hover */
        text-decoration: underline;
        /* Maintain underline on hover */
    }
    </style>
</head>

<body>
    <?php include 'Partials/_header.php';?>
    <?php include 'Partials/_dbconnect.php';?>
    <div class="container bg-light">
        <?php
    $id=$_GET['catid'];
    $sql="SELECT * FROM `categories` WHERE category_id=$id";
    $result=mysqli_query($conn,$sql);
    while($row=mysqli_fetch_assoc($result)){
        $catname=$row['category_name'];
        $catdesc=$row['category_description'];
    }
    ?>

        <?php
    // session_start();
    $showAlert=false;
        $method=$_SERVER['REQUEST_METHOD'];
        if($method=='POST'){
            //Insert into DB
            $th_title=$_POST['title'];
            $th_title=str_replace("<","&lt;",$th_title);
            $th_title=str_replace(">","&gt;",$th_title);
            $th_desc=$_POST['desc'];
            $th_desc=str_replace("<","&lt;",$th_desc);
            $th_desc=str_replace(">","&gt;",$th_desc);
            $th_uid=$_SESSION['uid'];
            $sql="INSERT INTO `threads` ( `thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) VALUES ('$th_title', '$th_desc', '$id', '$th_uid', current_timestamp());";
            $result=mysqli_query($conn,$sql);
            $showAlert=true;
            if($showAlert){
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
                <strong>Success!</strong> Your thread has been added! Please wait for someone\'s response.
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
            }
        }
    ?>

        <!-- Category container -->
        <!-- <div class="container my-4">
        <div class="jumbotron bg-light p-5 shadow">
        <div class="col-md-4 d-flex">
                    <img src="https://source.unsplash.com/500x400/?coding,python" class="img-fluid rounded-start" alt="...">
                </div>
            <h1 class="display-4">Welcome to <?php echo $catname;?> Forum</h1>
            <p class="lead"><?php echo $catdesc;?></p>
            <hr class="my-4">
            <p>Treat others online as you would treat them in real life.
                Be tolerant towards other's viewpoints; respectfully disagree when opinions do not align.
                Respect the privacy and personal information of other alumni.
                Communicate with courtesy and respect.
            </p>
            <a class="btn btn-primary btn-lg" href="#" role="button">Learn more</a>
        </div>
    </div> -->
        <div class="container p-4">
            <div class="jumbotron bg-light p-0 shadow">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <!-- https://source.unsplash.com/500x620/?coding,python -->
                        <img src="https://source.unsplash.com/500x400/?coding,python"
                            class="img-fluid rounded-start jumbotron-image" alt="...">
                    </div>
                    <div class="col-md-8 p-5">
                        <h1 class="display-4">Welcome to <?php echo $catname;?> Forum</h1>
                        <p class="lead"><?php echo $catdesc;?></p>
                        <hr class="my-4">
                        <p>Treat others online as you would treat them in real life.
                            Be tolerant towards other's viewpoints; respectfully disagree when opinions do not align.
                            Respect the privacy and personal information of other alumni.
                            Communicate with courtesy and respect.
                        </p>
                        <a class="btn btn-outline-secondary btn-lg" href="#" role="button">Learn more</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <h1>Start a Discussion</h1>
            <?php
            if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <h3 class="alert-heading">Start a Discussion!</h3>
                <p><strong>Hey There! </strong>start a discussion by asking question of '.$catname.'!</p>
                <hr>
                <p class="mb-0">Please read the community guidelines carefully before posting anything.</p>
            </div>';
            }
            else{
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <h3 class="alert-heading">Start a Discussion!</h3>
                <p><strong>Hey There! </strong> you are not loggedin. Please <a data-bs-toggle="modal" data-bs-target="#loginModal" id="lnk">login</a> to start a discussion by asking question of '.$catname.'!</p>
                <hr>
                <p class="mb-0">Please read the community guidelines carefully before posting anything.</p>
            </div>';
            }
        ?>
        </div>
        <div class="container">
            <?php
        if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
            echo '<button id="askQuestionButton" class="btn btn-outline-success my-3">Ask a Question</button>
            <!-- Form area -->
            <form id="questionForm" style="display: none;" action="'.$_SERVER['REQUEST_URI'].'" method="post">
                <div class="alert alert-success alert-dismissible fade show">
                    <div class="mb-3">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <label for="exampleFormControlInput1" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="question goes here" required>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label">Description</label>
                        <textarea class="form-control" id="desc" name="desc" rows="3"
                            placeholder="Description goes here" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success ">Post</button>
                </div>
            </form>';
        }
        ?>

            <h1>Browse Questions</h1>
            <?php
    $id=$_GET['catid'];
    $sql="SELECT * FROM `threads` WHERE thread_cat_id=$id";
    $result=mysqli_query($conn,$sql);
    $noResult=true;
    while($row=mysqli_fetch_assoc($result)){
        $noResult=false;
        $title=$row['thread_title'];
        $thread_desc=$row['thread_desc'];
        $th_id=$row['thread_id'];
        $th_us=$row['thread_user_id'];

        $sql2="SELECT user_name FROM `users` WHERE sno='$th_us'";
        $result2=mysqli_query($conn,$sql2);
        $row2=mysqli_fetch_assoc($result2);
        $untl=$row2['user_name'];
        echo '<div class="media d-flex my-3">
        <img src="Partials/user.png" class="mr-3" alt="..." width="70px" height="50px">
        <div class="media-body shadow-sm p-3 bg-light">
        <p class="py-0"><h4>'.$untl.'</h4></p>
            <h5 class="mt-0"><a href="threads.php?tid='.$th_id.'&cid='.$id.'&un='.$untl.'" class="nodec">'.$title.'</a>
            </h5>'.$thread_desc.'
        </div>
    </div>';
    }
    // echo'<h3>Start a Discussion</h3>';
    // echo var_dump($noResult);
    if($noResult){
echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
<h3 class="alert-heading">No questions yet!</h3>
<p><strong>Hey There!</strong> Be the first person to ask question of '.$catname.'!</p>
<hr>
<p class="mb-0">Please read the community guidelines carefully before posting anything.</p>
</div>';
// Actual 1
//         echo'<div class="alert alert-success alert-dismissible fade show" role="alert">
//   <strong>Hey There!</strong> Be the first person to ask question of '.$catname.'!
//   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
// </div>';
//---------------------------------------------------------------------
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
// echo '<div class="alert alert-success alert-dismissible d-flex align-items-center" role="alert">
// <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Info:"><use xlink:href="#info-fill"/></svg>
// <div>
// <strong>Hey There!</strong> Be the first person to ask question of '.$catname.'!
// </div>
// <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
// </div>';
//         echo "<h4><b>Be the first person to ask question of ".$catname."!</b></h4>";
    }
    ?>
        </div>
        <br>
</div>
        <?php include 'Partials/_footer.php';?>
    
    <!-- Script 1 -->
    <script>
    // Get references to the button and form
    const askQuestionButton = document.getElementById('askQuestionButton');
    const questionForm = document.getElementById('questionForm');

    // Add click event listener to the button
    askQuestionButton.addEventListener('click', () => {
        // Toggle the display of the form
        if (questionForm.style.display === 'none') {
            questionForm.style.display = 'block';
        } else {
            questionForm.style.display = 'none';
        }
    });
    </script>

    <!-- ========================================================= -->
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    
</body>

</html>