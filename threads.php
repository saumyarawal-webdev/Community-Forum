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
        #lnk1 {
    color: blue;
    text-decoration: underline;
    cursor: pointer; /* Change mouse pointer to hand on hover */
    transition: color 0.3s; /* Add a smooth color transition */
}

/* Apply hover effect */
#lnk1:hover {
    color: #00008B; /* Change link color on hover */
    text-decoration: underline; /* Maintain underline on hover */
}
        </style>
</head>

<body>
   <?php include 'Partials/_header.php';?>
   <div class="container bg-light">
    <?php include 'Partials/_dbconnect.php';?>
    <?php
    $cid=$_GET['cid'];
    $tun=$_GET['un'];
    $sql="SELECT * FROM `categories` WHERE category_id=$cid";
    $result=mysqli_query($conn,$sql);
    while($row=mysqli_fetch_assoc($result)){
        $catname=$row['category_name'];
    }
    ?>
    <?php
    $tid=$_GET['tid'];
    $sql="SELECT * FROM `threads` WHERE thread_id=$tid";
    $result=mysqli_query($conn,$sql);
    while($row=mysqli_fetch_assoc($result)){
        $title=$row['thread_title'];
        $description=$row['thread_desc'];
    }
    ?>

    <!-- comment form php code -->
    <?php
    
    $showAlert=false;
        $method=$_SERVER['REQUEST_METHOD'];
        if($method=='POST'){
            //Insert into DB
            $comment=$_POST['comment'];
            $comment=str_replace("<","&lt;",$comment);
            $comment=str_replace(">","&gt;",$comment);
            $cb = $_SESSION['uid'];
            $sql="INSERT INTO `comments` (`comment_content`, `thread_id`, `comment_by`, `comment_time`) VALUES ('$comment', '$tid', '$cb', current_timestamp());";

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
                <strong>Success!</strong> Your answer has been added!
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
            }
        }
    ?>  

    <!-- Category container -->

    <!-- <div class="container my-4">
        <div class="jumbotron bg-light p-0 shadow">
            <div class="row align-items-center">
                
                <div class="col-md-8 p-5">
                    <h1 class="display-4"><?php echo $title;?></h1>
                    <p class="lead"><?php echo $description;?></p>
                    <hr class="my-4">
                    <p>Treat others online as you would treat them in real life.
                        Be tolerant towards other's viewpoints; respectfully disagree when opinions do not align.
                        Respect the privacy and personal information of other alumni.
                        Communicate with courtesy and respect.
                    </p>
                    <p class="">Posted by : Sem</p>
                </div>
            </div>
        </div>
    </div> -->
    <div class="container p-4">
        <div class="jumbotron bg-light p-5 shadow position-relative">
        <p class="position-absolute top-0 end-0 border border-dark bg-light p-1 rounded"><?php echo $catname; ?></p>
            <div class="col-md-4 d-flex">
            </div>
            
            <h1 class="display-4"><?php echo $title;?></h1>
            <p class="lead"><?php echo $description;?></p>
            <hr class="my-4">
            <p>Treat others online as you would treat them in real life.
                Be tolerant towards other's viewpoints; respectfully disagree when opinions do not align.
                Respect the privacy and personal information of other alumni.
                Communicate with courtesy and respect.
            </p>
            
            <p>Posted by : <b><?php echo $tun;?></b></p>
        </div>
    </div>
    <div class="container">
    <h1>Discussion</h1>
        <?php
        if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <h3 class="alert-heading">Start a Discussion!</h3>
            <p><strong>Hey There! </strong>start a discussion by answering question of '.$catname.'!</p>
            <hr>
            <p class="mb-0">Please read the community guidelines carefully before posting anything.</p>
        </div>';
        }
        else{
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <h3 class="alert-heading">Start a Discussion!</h3>
            <p><strong>Hey There! </strong>you are not loggedin. Please <a data-bs-toggle="modal" data-bs-target="#loginModal" id="lnk1">login</a> for posting a answer'. $catname.'!</p>
            <hr>
            <p class="mb-0">Please read the community guidelines carefully before posting anything.</p>
        </div>';
        }
        
        ?>
    </div>
    <div class="container">   
        <!-- Catogary php -->
        <!-- Catogary php ends -->
       <?php
       if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
        echo ' <button id="addCommentButton" class="btn btn-outline-success my-3">Add Answer</button>

        <!-- Form area -->
        <form id="commentForm" style="display: none;" action="'.$_SERVER['REQUEST_URI'].'" method="post">
            <div class="alert alert-success alert-dismissible fade show">
                
                <div class="mb-3">
                    <h4 class="alert-heading">Post an answer!</h4>
                    <!-- <p class="position-absolute top-0 end-0 border border-success rounded"><?php echo $catname; ?></p> -->
                    <hr>
                    <label for="exampleFormControlTextarea1" class="form-label">Answer</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3"
                        placeholder="Answer goes here" required></textarea>
                </div>
                <hr>
                <p>Please read the community guidelines carefully before posting anything.</p>
                <button type="submit" class="btn btn-outline-success">Post</button>
            </div>
        </form>
        ';
       }
       ?>
        <?php
    $id = $_GET['tid'];
    $sql = "SELECT * FROM `comments` WHERE thread_id=$id";
    $noResult = true;
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $noResult = false;
        $content = $row['comment_content'];
        $cmtby=$row['comment_by'];
        $sql2="SELECT user_name FROM `users` WHERE sno='$cmtby'";
        $result2=mysqli_query($conn,$sql2);
        $row2=mysqli_fetch_assoc($result2);
        $untl=$row2['user_name'];
        $icon = '<svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 448 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><style>svg{fill:#1c6917}</style><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg>';
        echo '<div class="media d-flex my-3">
        <img src="Partials/user.png" class="mr-3" alt="..." width="70px" height="50px" style="mix-blend-mode:darken;">
        <div class="media-body shadow-sm p-3 bg-light">
        <p class="my-0"><b>'.$untl.'</b></p>

        ' . $content . '
        </div>
    </div>';
    }

    if ($noResult) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <h3 class="alert-heading">No Answers yet!</h3>
        <p><strong>Hey There!</strong> Be the first person to answer the question of '. $catname.' category!</p>
        <hr>
        <p class="mb-0">Please read the community guidelines carefully before posting anything.</p>
        </div>';
    }
?>
    </div>
    <br>
</div>
    <?php include 'Partials/_footer.php';?>

    <!-- Script 1 -->
    <script>
    // Get references to the button and form
    const addCommentButton = document.getElementById('addCommentButton');
    const commentForm = document.getElementById('commentForm');

    // Add click event listener to the button
    addCommentButton.addEventListener('click', () => {
        // Toggle the display of the form
        if (commentForm.style.display === 'none') {
            commentForm.style.display = 'block';
        } else {
            commentForm.style.display = 'none';
        }
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->

</body>

</html>