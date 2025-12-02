<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="bootstrap/css/bootstrap.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="Partials/favicon.png">
    <link rel="stylesheet" href="style.css">
    <title>Codig Forum - About Us</title>
    <style>
        body {
            background-image: url('Partials/doodle1.png');
            background-repeat: repeat;
            background-position: center;
            overflow-x: hidden;
        }
        .char{
            font-size:25px;
        }

        .container{
            min-height:750px;
            margin-left:200px;
        }
        p{
            text-align:justify;
        }
        .con{
            padding-left:200px;
        }
        img{
            margin-top:50px;
        }
    </style>
</head>

<body>
    <?php include 'Partials/_header.php'; ?>
    <?php include 'Partials/_dbconnect.php'; ?>

    
        <div class="container bg-light py-4">
            
        <h2 class="text-center">About Codig Forum</h2>
        <div class="con">
        <div class="row">
            <div class="col-md-2">
                <img src="https://source.unsplash.com/500x400/?coding,c++" class="img-fluid rounded-start"
                    alt="Project Image 1">
            </div>
            <div class="col-md-8">
            <p>
                    <span class="char">C</span>odig Forum is a community-driven Q&A platform designed for tech
                    enthusiasts, developers, and programmers. Our mission is to provide a collaborative space where
                    individuals can connect, share knowledge, and engage in meaningful discussions related to various
                    technologies and programming languages. In the dynamic realm of technology and programming, Codig
                    Forum emerges as a beacon for the global community of tech enthusiasts, developers, and programmers.
                    Rooted in the essence of collaboration and knowledge-sharing, this platform offers a unique space
                    where individuals can pose questions, seek solutions, and engage in vibrant discussions tailored to
                    specific technologies and programming languages. It transcends the traditional Q&A model, fostering a
                    holistic environment where troubleshooting, advice-sharing, and exploration of the latest trends
                    become seamless endeavors.
                </p>
            </div>
        </div>

        <div class="row">
    
                <div class="col-md-8">
                <p>
                    
                    <span class="char">C</span>odig Forum: Welcome to Codig Forum, where technology meets collaboration.
                    Our platform is designed to empower tech enthusiasts, developers, and programmers by providing a
                    space where questions are answered, knowledge is shared, and innovation thrives. Whether you're a
                    seasoned coder or just starting, Codig Forum is your go-to destination for all things tech. Join
                    our vibrant community, explore diverse discussions, and elevate your tech journey with Codig Forum's
                    dynamic and collaborative environment. Experience the power of shared insights, stay updated on the
                    latest trends, and grow your expertise alongside a supportive community of like-minded individuals.
                    Codig Forum is not just a platform; it's a catalyst for tech synergy.
                </p>
         
    </div>
    <div class="col-md-2">
            <img src="https://source.unsplash.com/600x500/?coding,python" class="img-fluid rounded-start"
                        alt="..."></div>
    </div>
    <div class="row">
            <div class="col-md-2">
                <img src="https://source.unsplash.com/600x500/?coding,Q&A" class="img-fluid rounded-start"
                    alt="...">
            </div>
            <div class="col-md-8">
                <p>
                    <span class="char">B</span>uilding a Knowledge Repository: At the core of Codig Forum is a steadfast
                    commitment to constructing a vast knowledge repository. Here, coding challenges find creative
                    solutions, best practices are generously shared, and the latest technological developments are
                    thoughtfully discussed. Codig Forum transcends being a mere forum; it emerges as a living,
                    breathing library—a collective tech wisdom hub. This repository is a dynamic space where each
                    question, answer, and interaction contributes to the wealth of knowledge, fostering a continuous
                    cycle of learning and innovation within the tech community. Dive into this digital library, where
                    the exchange of ideas propels the entire community forward. Codig Forum is not just about
                    discussion; it's about building a lasting legacy of tech knowledge.
                </p>
            </div>
        </div>
    </div>
    </div>

    <?php include 'Partials/_footer.php'; ?>

    <!-- Bootstrap JS and other scripts if needed -->

</body>

</html>