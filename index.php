<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="bootstrap/css/bootstrap.css" rel="stylesheet">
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
    </style>


</head>

<body>
    <?php include 'Partials/_dbconnect.php';?>
    <?php include 'Partials/_header.php';?>
<!-- Category Insert PHP -->
<?php
     $method=$_SERVER['REQUEST_METHOD'];
     if($method=='POST'){
         //Insert into DB
         
         include 'Partials/_dbconnect.php';
         
         $catname = $_POST['cat_name'];
         $catdesc = $_POST['cat_desc'];
         
         $existsql = "SELECT * FROM `categories` WHERE category_name = '$catname'";
         $result = mysqli_query($conn, $existsql);
         
         if (!$result) {
             die("Error: " . mysqli_error($conn));
         }
         
         $numRows = mysqli_num_rows($result);
         
         if ($numRows > 0) {
            echo '<div class="alert alert-warning alert-dismissible fade show my-0" role="alert">
            <strong>Oops!</strong>Category already exist.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
         } 
         else {
             $sql = "INSERT INTO `categories` (`category_name`, `category_description`, `created`) VALUES ('$catname', '$catdesc', current_timestamp())";
             $result = mysqli_query($conn, $sql);
             
             echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
  <strong>Success!</strong>Category added.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
         }
        }
    ?>
    <!-- slider starts here-->
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://source.unsplash.com/2400x700/?javascript,coding,apple" class="d-block w-100"
                    alt="...">
            </div>
            <div class="carousel-item">
                <img src="https://source.unsplash.com/2400x700/?coding,python,laptop" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="https://source.unsplash.com/2400x700/?coding,java,web,apple" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    
    <!-- Category container -->
    <div class="bg-light"><br></div>
    <div class="container bg-light p-3">
        <h2 class="text-center my-3">Community Forum</h2>

        <div class="row cus">
            <!-- fetch all the categories -->
            <?php
            $sql="SELECT * FROM `categories`";
            $result=mysqli_query($conn,$sql);
            while($row=mysqli_fetch_assoc($result)){
                // echo $row['category_id'];
                // echo $row['category_name'];
                $id=$row['category_id'];
                $cat=$row['category_name'];
                $desc=$row['category_description'];
                echo '<div class="col-md-4 my-4">
                <div class="card" style="width: 18rem;">
                    <!-- "https://source.unsplash.com/500x400/?coding,python" -->
                    <img src="https://source.unsplash.com/500x400/?coding,'.$cat.'" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">'.$cat.'</h5>
                        <p class="card-text">'.substr($desc,0,90).'...</p>
                        <a href="threadlist.php?catid='.$id.'" class="btn btn-primary">Browse Thread</a>
                    </div>
                </div>
                </div>';

            }
            ?>
            <!-- Use for loop -->
        </div>
        <?php 
        if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
        echo '<div class="d-flex justify-content-center">
        <button type="button" class="btn btn-outline-primary m-3" id="addCatButton">
            Add Category
        </button>
    </div>';
    }
        ?>
        
    
        
        <!-- Form area -->
        <form id="catForm" style="display: none;" action="<?php echo $_SERVER['REQUEST_URI']?>" method="post">
            <div class="alert alert-success alert-dismissible fade show mx-5">
                <div class="mb-3">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <h4 class="alert-heading text-center">Add a Category</h4>
                    <hr>
                    <label for="cat_name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="cat_name" name="cat_name"
                        placeholder="Name of the Category" required>
                </div>
                <div class="mb-3">
                    <label for="cat_desc" class="form-label">Category Description :</label>
                    <textarea class="form-control" id="cat_desc" name="cat_desc" rows="3"
                        placeholder="Description goes here" required></textarea>
                </div>
                <hr>
                <p>Please read the community guidelines carefully before posting anything.</p>
                <button type="submit" class="btn btn-outline-success">Post</button>
            </div>
        </form>
    </div>
    <?php include 'Partials/_footer.php';?>


    <!-- Optional JavaScript; choose one of the two! -->
    <!-- Include jQuery -->

    <!-- Include Bootstrap JS (including the modal component) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script>
    // Get references to the button and form
    const addCommentButton = document.getElementById('addCatButton');
    const commentForm = document.getElementById('catForm');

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




</body>

</html>