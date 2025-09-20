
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

    <div class="container m-md-5 m-3 text-light">
        <h1 class="h1">Admin Control Page</h1>
        <p>Submitted By: Venz Runneil Milado & Deo Seth Jabagat // BSIT - 2B // IT 263</p>
        <button role="button" class="btn btn-lg mb-4 btn-primary" data-bs-toggle="modal" data-bs-target="#addShow">Add Show</button>
        <p>* Edited poster images may not immediately update due to browser cookies</p>

        <!-- Modal -->
        <div class="modal fade" id="addShow" tabindex="-1" aria-labelledby="addShowLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h1 class="modal-title fs-5" id="addShowLabel">Add Entry</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../includes/addshow.inc.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body bg-dark text-light">
                    <h1 class="modal-title fs-5 mb-3">Add Show</h1>
                        <div class="form-floating mb-2">
                            <input autocomplete="off" type="text" required class="form-control bg-dark text-light" id="floatingTitle" placeholder="name@example.com" name="title">
                            <label for="floatingTitle" class="text-light">Title</label>
                        </div>
                        <div class="mb-3">
                            <label for="formFile" required class="form-label">Poster Image</label>
                            <input class="form-control" type="file" id="formFile" name="image">
                        </div>
                        <div class="form-floating mb-3">
                            <select class="form-select bg-dark text-light" id="floatingSelect" aria-label="Floating label select example" name="airingStatus">
                                <option value="Completed">Completed</option>
                                <option value="Ongoing">Ongoing</option>
                                <option value="Upcoming">Upcoming</option>
                            </select>
                            <label for="floatingSelect" class="text-light">Watching Status</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input autocomplete="off" type="number" min="0" required class="form-control bg-dark text-light" id="floatingSeason" placeholder="name@example.com" name="seasonNumber">
                            <label for="floatingSeason" class="text-light">Season Number</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input autocomplete="off" type="number" min="0" class="form-control bg-dark text-light" id="floatingEpisode" placeholder="name@example.com" name="episodeNumber">
                            <label for="floatingEpisode" class="text-light">Episodes</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input autocomplete="off" type="text" required class="form-control bg-dark text-light" id="floatingGenre" placeholder="name@example.com" name="genre">
                            <label for="floatingGenre" class="text-light">Genre(s)</label>
                        </div>
                    </div>
                    <div class="modal-footer bg-warning text-light">
                        <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
                        
                        <button type="submit" class="btn btn-success">Add Entry</button>
                    </div>
                </form>
                </div>
            </div>
        </div>

        <hr>
        <?php 
         if (isset($_SESSION['errors_adminedit'])) {
            echo "<div class='p-3 bg-secondary text-light mt-1 rounded'> Login Error: ";
            foreach ($_SESSION['errors_adminedit'] as $error) {
                echo $error;
            }
            echo "</div>";

            unset($_SESSION['errors_adminedit']);
          }
          if (isset($_SESSION['errors_admindelete'])) {
            echo "<div class='p-3 bg-secondary text-light mt-1 rounded'> Login Error: ";
            foreach ($_SESSION['errors_admindelete'] as $error) {
                echo $error;
            }
            echo "</div>";

            unset($_SESSION['errors_admindelete']);
          }
          if (isset($_SESSION['adminadd_success'])) {
            echo "<div class='p-3 bg-success text-light mt-1 rounded'>";
            echo $_SESSION['adminadd_success'];
            echo "</div>";

            unset($_SESSION['adminadd_success']);
          }
          if (isset($_SESSION['adminedit_success'])) {
            echo "<div class='p-3 bg-success text-light mt-1 rounded'>";
            echo $_SESSION['adminedit_success'];
            echo "</div>";

            unset($_SESSION['adminedit_success']);
          }
          if (isset($_SESSION['admindelete_success'])) {
            echo "<div class='p-3 bg-secondary text-light mt-1 rounded'>";
            echo $_SESSION['admindelete_success'];
            echo "</div>";

            unset($_SESSION['admindelete_success']);
          }
        ?>
        <table class="table table-dark table-hover" style="background-color: #171615 !important;">
            <thead class="h5">
                <tr>
                <th scope="col">Poster</th>
                <th scope="col">Title</th>
                <th scope="col">Airing Status</th>
                <th scope="col">Season</th>
                <th scope="col">Episodes</th>
                <th scope="col">Genre(s)</th>
                <th scope="col"></th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                <?php  require_once '../includes/functions.inc.php';
                $shows = scrapeShows();
                foreach ($shows as $show) { ?>
                    <tr>
                        <th scope="row"><img src="../includes/uploads/<?= $show['IMAGE'] ?>" style="max-width: 100px;"></th>
                        <td><?= $show['TITLE'] ?></td>
                        <td><?= $show['AIRING_STATUS'] ?></td>
                        <td><?= $show['SEASON_NO'] ?></td>
                        <td><?= $show['EPISODE_NO'] ?></td>
                        <td><?= $show['GENRE'] ?></td>
                        <td><a class="link" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show['SHOW_ID'] ?>">Edit</a>, <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#delete<?= $show['SHOW_ID'] ?>">Delete</a></td>

                        <!-- Modal -->
                        <div class="modal fade" id="edit<?= $show['SHOW_ID'] ?>" tabindex="-1" aria-labelledby="edit<?= $show['SHOW_ID'] ?>Label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                    <div class="modal-header bg-warning">
                                        <h1 class="modal-title fs-5" id="edit<?= $show['SHOW_ID'] ?>Label">Edit Entry</h1>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="../includes/editshow.inc.php" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" value="<?= $show['SHOW_ID']?>" name="showId">
                                        <div class="modal-body bg-dark text-light">
                                        <h1 class="modal-title fs-5 mb-3"><?= $show['TITLE'].' Season '.$show['SEASON_NO'] ?></h1>
                                            <div class="form-floating mb-2">
                                                <input autocomplete="off" type="text" required value="<?= $show['TITLE'] ?>" class="form-control bg-dark text-light" id="floatingTitle" placeholder="name@example.com" name="title">
                                                <label for="floatingTitle" class="text-light">Title</label>
                                            </div>
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Poster Image</label>
                                                <input class="form-control" type="file" id="formFile" name="image">
                                            </div>
                                            <div class="form-floating mb-3">
                                                <select class="form-select bg-dark text-light" id="floatingSelect" aria-label="Floating label select example" name="airingStatus">
                                                    <option <?php if($show['AIRING_STATUS'] == 'Completed'){ echo'selected';}?> value="Completed">Completed</option>
                                                    <option <?php if($show['AIRING_STATUS'] == 'Ongoing'){ echo'selected';}?> value="Ongoing">Ongoing</option>
                                                    <option <?php if($show['AIRING_STATUS'] == 'Upcoming'){ echo'selected';}?> value="Upcoming">Upcoming</option>
                                                </select>
                                                <label for="floatingSelect" class="text-light">Watching Status</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input autocomplete="off" type="number" min="0" required value="<?= $show['SEASON_NO'] ?>" class="form-control bg-dark text-light" id="floatingSeason" placeholder="name@example.com" name="seasonNumber">
                                                <label for="floatingSeason" class="text-light">Season Number</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input autocomplete="off" type="number" min="0" required value="<?= $show['EPISODE_NO'] ?>" class="form-control bg-dark text-light" id="floatingEpisode" placeholder="name@example.com" name="episodeNumber">
                                                <label for="floatingEpisode" class="text-light">Episodes</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input autocomplete="off" type="text" required value="<?= $show['GENRE'] ?>" class="form-control bg-dark text-light" id="floatingGenre" placeholder="name@example.com" name="genre">
                                                <label for="floatingGenre" class="text-light">Genre(s)</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-warning text-light">
                                            <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
                                            
                                            <button type="submit" class="btn btn-success">Edit Entry</button>
                                        </div>

                                    </form>

                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="delete<?= $show['SHOW_ID'] ?>" tabindex="-1" aria-labelledby="delete<?= $show[0]['SHOW_ID'] ?>Label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                    <div class="modal-header bg-warning">
                                        <h1 class="modal-title fs-5" id="delete<?= $show['SHOW_ID'] ?>Label">Confirm Delete</h1>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="../includes/deleteshow.inc.php" method="POST">
                                        <input type="hidden" value="<?= $show['SHOW_ID']?>" name="showId">
                                        <div class="modal-body bg-dark text-light">
                                            <h1 class="modal-title fs-5 mb-3"><?= $show['TITLE'].' Season '.$show['SEASON_NO'] ?></h1>
                                            <p>Are you sure you want to delete this entry? Enter 'A1B2C3' to confirm.</p>
                                            <div class="form-floating mb-3">
                                                <input autocomplete="off" type="text" required class="form-control bg-dark text-light" id="confirm" placeholder="name@example.com" name="confirm">
                                                <label for="confirm" class="text-light">Confirm</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-warning text-light">
                                            <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
                                            
                                            <button type="submit" class="btn btn-secondary">Delete Entry</button>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>

                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

  <script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../includes/custom.js"></script>
</body>
</html>
