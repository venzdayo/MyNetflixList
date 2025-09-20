
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-Up</title>
    <link rel="stylesheet" href="../includes/main.css">
    <link rel="icon" type="image/x-icon" href="../includes/img/iconpng.png">
    <style>

        .form-floating label::after {
                    color: white !important;
                    background-color: #201F1D !important;
                }
    </style>
</head>
<body class="bg-dark">

    <nav class="navbar navbar-expand-lg bg-warning shadow-lg">
    <div class="container-fluid text-light d-flex">

        <a class="navbar-brand" href="../index.php">
          <img src="../includes/img/logo.png" alt="Bootstrap" width="auto" height="40">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-bs-theme="dark">
        <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse flex-row-reverse" id="navbarSupportedContent">
            <ul class="navbar-nav mb-2 mb-lg-0 me-lg-3">

                <li class="px-2 nav-item">
                    <a class="nav-link text-light" href="../pages/library.php">Library</a>
                </li>

                <?php 
                require_once '../includes/config_session.inc.php';

                if (isset($_SESSION['user_id'])) { ?>
                    
                    <li class="px-2 nav-item">

                        <!-- Button trigger modal -->
                        <a class="nav-link text-light" role="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Log-Out
                        </a>
                    
                    </li>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-header bg-primary">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Log-out</h1>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-dark">
                                Are you sure you want to log-out?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-gray-100 text-dark" data-bs-dismiss="modal">Close</button>
                                <form action="../includes/logout.inc.php" method="POST">
                                    <button type="submit" class="btn btn-secondary">Log-Out</button>
                                </form>
                            </div>
                            </div>
                        </div>
                    </div>

                <?php }                

                if (!isset($_SESSION['user_id'])) { ?>
                    
                    <li class="px-2 nav-item">

                        <!-- Button trigger modal -->
                        <a class="nav-link text-light" role="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Log-In
                        </a>
                    
                    </li>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Log-In</h1>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="../includes/login.inc.php" method="POST">
                                <input type="hidden" value="../pages/signup.php" name="path">
                                <div class="modal-body bg-dark text-light">
                                    <div class="form-floating mb-3">
                                        <input autocomplete="off" type="email" required class="form-control bg-dark text-light" id="floatingInput" placeholder="name@example.com" name="emailAddress">
                                        <label for="floatingInput" class="text-light">Email address</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="password" required class="form-control bg-dark text-light" id="showpass" placeholder="Password" name="passCode">
                                        <label for="showpass" class="text-light">Password</label>
                                        <div class="form-check mx-3 mt-2">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" onclick="myFunction()">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Show Password
                                            </label>
                                        </div>
                                    </div>
                                    <p class="p text-light">Don't Have an Account? <a href="signup.php">Sign-Up</a></p>
                                </div>
                                <div class="modal-footer bg-warning text-light">
                                    <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
                                    
                                    <button type="submit" class="btn btn-secondary">Log-In</button>
                                </div>

                            </form>
                            </div>
                        </div>
                    </div>

                <?php } ?>

                    

            </ul>
          </div>
    </div>
    </nav>
    
    <div class="container bg-warning m-md-5 p-md-5 m-1 p-1 py-5 rounded-5">

        <?php
          
          if (isset($_GET['signup']) && $_GET['signup'] == 'success') {
            echo "<div class='p-2 bg-success text-light my-2 rounded'>Sign-up Success! Please Log-In to continue.</div>";
          }
    
        ?>

      <h1 class="h1 text-light mb-5">Sign-Up</h1>

      <form action="../includes/signup.inc.php" method="POST">
        <div class="form-floating mb-3">
            <input autocomplete="off" type="text" required class="form-control bg-dark text-light" id="floatingInput" placeholder="Username" name="username">
            <label for="floatingInput" class="text-light">Username</label>
        </div>
        <div class="form-floating mb-3">
            <input autocomplete="off" type="email" required class="form-control bg-dark text-light" id="floatingInput" placeholder="name@example.com" name="emailAddress">
            <label for="floatingInput" class="text-light">Email address</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" required class="form-control bg-dark text-light" id="showpass2" placeholder="Password" name="passCode">
            <label for="showpass2" class="text-light">Password</label>
            <div class="form-check mx-3 mt-2">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" onclick="myFunction2()">
                <label class="form-check-label text-light" for="flexCheckChecked">
                    Show Password
                </label>
            </div>
        </div>

      <p class="p text-light mb-4">Already have an account? <a class="link-underline-primary" data-bs-toggle="modal" style="cursor: 
      pointer;" data-bs-target="#exampleModal">Log-In</a></p>

      <button class="btn mb-4 btn-primary btn-lg" type="submit">Sign-Up</button>

      </form>

      <p class="text-light">*Admin Login Email: admin@admin.com <br> *Admin Login Password: admin</p>
    
    </div>


  <script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../includes/custom.js"></script>
</body>
</html>
