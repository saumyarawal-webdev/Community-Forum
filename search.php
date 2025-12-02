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
    #incon {
        background-color: white;
    }

    body {
        background-image: url('Partials/doodle1.png');
        background-repeat: repeat;
        background-position: center;
        overflow-x: hidden;
        /* background-size: cover; */
    }

    .cus {
        margin-right: -4.75rem !important;
        margin-left: 0.25rem !important;
    }

    #addCat {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
    }

    .addbtn {
        margin-left: 950px;
    }

    .container {
        min-height: 523px;
    }
    </style>


</head>

<body>
    <?php include 'Partials/_header.php';?>
    <?php include 'Partials/_dbconnect.php';?>


    <!-- Search Results -->
    <div class="bg-light p-5">
        <div class="container">

            <h1>Search results for <em>"<?php echo $_GET['query']?>"</em></h1>

            <?php
        
         $query=$_GET['query'];
         $sql = "SELECT * FROM `threads` where match(`thread_title`,`thread_desc`) against('$query')";
         $noResult = true;
         $result = mysqli_query($conn, $sql);
     
         while ($row = mysqli_fetch_assoc($result)) {
             $noResult = false;
             $title = $row['thread_title'];
             $desc=$row['thread_desc'];
             $th_id=$row['thread_id'];
             $th_cat_id=$row['thread_cat_id'];
             $th_user_id=$row['thread_user_id'];

             $sql2="SELECT user_name FROM `users` WHERE sno='$th_user_id'";
             $result2=mysqli_query($conn,$sql2);
             $row2=mysqli_fetch_assoc($result2);
             $untl=$row2['user_name'];
             $url="/Forum/threads.php?tid=".$th_id."&cid=".$th_cat_id."&un=".$untl;
             echo '<div class="result"> <h3><a href="'.$url.'">'.$title.'</a></h3>
             <p>'.$desc.'</p></div>';
         }
         if($noResult){
            echo '<br><div class="alert alert-warning fade show" role="alert">
            
            <h2 class="alert-heading">No Results found!</h2>
            <p><strong>Sorry! </strong>there is no thread matched with your entered keywords.</p>
            <hr>
            <p class="mb-0">Suggestions:
            <ul>
            <li>Make sure that all words are spelled correctly.</li>
            <li>Try different keywords.</li>
            <li>Try more general keywords.</li>
            </ul>
            </p>
            </div>';
         }
    ?>
        </div>
        <br>
        <br>
    </div>

    <?php include 'Partials/_footer.php';?>

</body>

</html>