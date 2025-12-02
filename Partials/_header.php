<html>
  <head>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 

  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
  <style>
    #power {
    font-size: 2em;
    color: #2d7d2e;
    transition: color 0.3s; /* Add a smooth transition for color change */
    margin-top:8px;
      }
#power:hover {
    color: red; /* Change the color to red on hover */
}
  </style>
  </head>
  <body>
  <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
<div class="container-fluid">
  <a class="navbar-brand" href="/Forum">TECHQUERYHUB</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="/Forum">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="about.php">About</a>
      </li>
      <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Categories
  </a>
  <div class="dropdown-menu" aria-labelledby="navbarDropdown">
    <?php
    include '_dbconnect.php';
    $sql = "SELECT category_name, category_id FROM `categories` LIMIT 3";
    #add LIMIT 3 at the end of sql query.
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
      echo '<a class="dropdown-item" href="/Forum/threadlist.php?catid=' . $row['category_id'] . '">' . $row['category_name'] . '</a>';
    }
    ?>
  </div>
</li>
      <li class="nav-item">
        <a class="nav-link" href="contact.php" tabindex="-1" >Contact</a>
      </li>
    </ul>
    <form class="d-flex" action="search.php" method="get">
      <input class="form-control me-2" name="query" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-success" type="submit">Search</button>
    </form>
    <?php
    session_start();
      if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
      $un=$_SESSION['useremail'];
      $sql="SELECT * FROM `users` WHERE user_email='$un'";
    $result=mysqli_query($conn,$sql);
           while($row=mysqli_fetch_assoc($result)){
               $uname=$row['user_name'];   
           }
      $icon = '<svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 448 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><style>svg{fill:#1c6917}</style><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg>';
      
      echo '<div class = "btn-group mx-2" role="group">
      <span data-bs-toggle="tooltip" data-bs-placement="top" title="' . $uname . '" class="mx-2">'.$icon.'
      </span><span data-bs-toggle="tooltip" data-bs-placement="top" title="Logout" class="" id="logoutButton">
      <a href="/Forum/Partials/_logout.php">
      <button class="btn btn-success" type="submit">Logout</button>
      </a>
  </span>
  </div>';
    }
    else{
      echo '<div class="mx-2">
      <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
      <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#signupModal">Sign up</button>
      </div>';
    }
    
    
    
echo  '</div>
</div>
</nav>';

include 'Partials/_loginModal.php'; 
include 'Partials/_signupModal.php'; 
include 'Partials/_addCat.php'; 

if(isset($_GET['error'])){
  $err=$_GET['error'];
  echo '<div class="alert alert-danger alert-dismissible fade show my-0" role="alert">
  <strong>Oops! </strong>'.$err.'
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}
else if(isset($_GET['signupsuccess']) && $_GET['signupsuccess']==true){
  echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
  <strong>Success!</strong> You can now login.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}
else if(isset($_GET['login']) && $_GET['login']==false){
  $err=$_GET['err'];
  echo '<div class="alert alert-danger alert-dismissible fade show my-0" role="alert">
  <strong>Oops! </strong>'.$err.'
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}
// else if(isset($_GET['catadd']) && $_GET['catadd']==true){
//   echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
//   <strong>Success!</strong> Category is added.
//   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
// </div>';
// }
// else if(isset($_GET['catadd']) && $_GET['catadd']==false && isset($_GET['error']) ){
//   echo '<div class="alert alert-danger alert-dismissible fade show my-0" role="alert">
//   <strong>Oops!</strong>'.$_GET['error'].
//   '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
// </div>';
// }
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>
</body>
</html>