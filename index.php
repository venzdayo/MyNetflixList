
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyNetflixList</title>
    <link rel="stylesheet" href="includes/main.css">
    <link rel="icon" type="image/x-icon" href="includes/img/iconpng.png">
    <style>

        .form-floating label::after {
                    color: white !important;
                    background-color: #201F1D !important;
                }
        
        .card img {
            max-height: 500px !important;
            object-fit: cover !important;
            object-position: top;
        }

    </style>
</head>
<body class="bg-dark mb-5">

    <nav class="navbar navbar-expand-lg bg-warning shadow-lg">
    <div class="container-fluid text-light d-flex">

        <a class="navbar-brand" href="index.php">
          <img src="includes/img/logo.png" alt="Bootstrap" width="auto" height="40">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-bs-theme="dark">
        <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse flex-row-reverse" id="navbarSupportedContent">
            <ul class="navbar-nav mb-2 mb-lg-0 me-lg-3">

                    <li class="px-2 nav-item">
                        <a class="nav-link text-light" href="pages/library.php">Library</a>
                    </li>

                <?php 
                require_once 'includes/config_session.inc.php';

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
                            <div class="modal-body bg-dark text-light">
                                Are you sure you want to log-out?
                            </div>
                            <div class="modal-footer bg-dark text-light">
                                <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
                                <form action="includes/logout.inc.php" method="POST">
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
                            <form action="includes/login.inc.php" method="POST">
                                <input type="hidden" value="../index.php" name="path">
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
                                    <p class="p text-light">Don't Have an Account? <a href="pages/signup.php">Sign-Up</a></p>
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

    <div class="row px-5 pt-5 w-100">

        <div class="container col-12 mx-auto">
            <img class="d-block mx-auto" src="includes/img/logo.png" alt="logo">
        </div>    
        
        <?php
          
          if (isset($_SESSION['errors_login'])) {
            echo "<div class='p-3 bg-secondary text-light mt-5 rounded'> Login Error: ";
            foreach ($_SESSION['errors_login'] as $error) {
                echo $error;
            }
            echo "</div>";

            unset($_SESSION['errors_login']);
          }
          if (isset($_SESSION['errors_edit'])) {
            echo "<div class='p-3 bg-secondary text-light mt-5 rounded'> Edit Error: ";
            foreach ($_SESSION['errors_edit'] as $error) {
                echo $error;
            }
            echo "</div>";

            unset($_SESSION['errors_edit']);
          }
    
        ?>

        <div class="container pt-5 px-5 col-12 d-flex flex-wrap justify-content-center">

            <?php 
                require_once "includes/functions.inc.php";
                $shows = scrapeShows();
                if (isset($_SESSION['user_id'])) {
                    $watchlistIDs = scrapeWatchlistIDs($_SESSION['user_id'], 'all');
                    // var_dump($watchlistIDs);
                }

                // var_dump($watchlistIDs);
                
                foreach ($shows as $show) {
            ?>    
                <div class="card bg-dark border-dark mx-2 mb-4" style="width: 18rem;">
                    <img src="includes/uploads/<?= $show['IMAGE'] ?>" class="card-img-top" alt="<?= $show['IMAGE'] ?>">
                    <div class="card-body text-light">
                        <h5 class="card-title h3"><?= $show['TITLE']; if ($show['SEASON_NO'] > 1) { echo ' '.$show['SEASON_NO'];}?></h5>
                        <p class="card-text my-0"><strong>Status:</strong> <?= $show['AIRING_STATUS'] ?></p>
                        <p class="card-text my-0"><strong>Season:</strong> <?= $show['SEASON_NO'] ?></p>
                        <p class="card-text my-0"><strong>Episodes:</strong> <?= $show['EPISODE_NO'] ?></p>
                        <p class="card-text my-0"><strong>Genre(s):</strong> <?= $show['GENRE'] ?></p>

                        <?php if (!isset($_SESSION["user_id"])) { ?>
                            <button class="btn  btn-lg btn-primary mt-4" role="button" data-bs-toggle="modal" data-bs-target="#exampleModal">Add to list</button>
                        <?php } else if (isset($_SESSION["user_id"]) && in_array($show['SHOW_ID'], $watchlistIDs)) { 
                            $wlDetails = scrapeWatchlistDetails($_SESSION['user_id'], $show['SHOW_ID']);                            
                            // print_r($wlDetails);
                            ?>
                            <button class="btn btn-lg btn-success mt-4" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show['SHOW_ID'] ?>">Edit Entry</button>

                            <!-- Modal -->
                            <div class="modal fade" id="edit<?= $show['SHOW_ID'] ?>" tabindex="-1" aria-labelledby="edit<?= $show['SHOW_ID'] ?>Label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                    <div class="modal-header bg-warning">
                                        <h1 class="modal-title fs-5" id="edit<?= $show['SHOW_ID'] ?>Label">Edit Entry</h1>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="includes/editlist.inc.php" method="POST">
                                        <input type="hidden" value="<?= $show['SHOW_ID']?>" name="showId">
                                        <input type="hidden" value="../index.php" name="path">
                                        <div class="modal-body bg-dark text-light">
                                        <h1 class="modal-title fs-5 mb-3"><?= $show['TITLE'].' Season '.$show['SEASON_NO'] ?></h1>
                                            <div class="form-floating mb-3">
                                                <input autocomplete="off" type="number" min="0" max="<?= $show['EPISODE_NO'] ?>" required value="<?= $wlDetails[0]['CURRENT_EPISODE'] ?>" class="form-control bg-dark text-light" id="floatingNumber" placeholder="name@example.com" name="episodeNumber" oninput="matchOptions(<?=$show['EPISODE_NO']?>)">
                                                <label for="floatingNumber" class="text-light">Current Episode</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <select class="form-select bg-dark text-light" id="floatingSelect" aria-label="Floating label select example" name="watchStatus">
                                                    <?php if ($show['AIRING_STATUS'] != 'Upcoming') {?>
                                                        <option <?php if($wlDetails[0]['SHOW_STATUS'] == 'Watching'){ echo'selected';}?> value="Watching">Watching</option>
                                                        <option <?php if($wlDetails[0]['SHOW_STATUS'] == 'Completed'){ echo'selected';}?> value="Completed">Completed</option>
                                                        <option <?php if($wlDetails[0]['SHOW_STATUS'] == 'On Hold'){ echo'selected';}?> value="On Hold">On Hold</option>
                                                        <option <?php if($wlDetails[0]['SHOW_STATUS'] == 'Dropped'){ echo'selected';}?> value="Dropped">Dropped</option>
                                                    <?php } ?>
                                                    <option <?php if($wlDetails[0]['SHOW_STATUS'] == 'Plan to Watch'){ echo'selected';}?> value="Plan to Watch">Plan to Watch</option>
                                                </select>
                                                <label for="floatingSelect" class="text-light">Watching Status</label>
                                            </div>
                                            <p class="mb-1">* Visit <span><a href="pages/library.php">Library</a></span> to Delete.</p>
                                        </div>
                                        <div class="modal-footer bg-warning text-light">
                                            <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
                                            
                                            <button type="submit" class="btn btn-success">Edit Entry</button>
                                        </div>

                                    </form>

                                    </div>
                                </div>
                            </div>
                        <?php } else if (isset($_SESSION["user_id"])) { ?> 
                            <form action="includes/addtolist.inc.php" method="POST">
                                <input type="hidden" value="<?= $show['SHOW_ID']?>" name="showId">
                                <input type="hidden" value="0" name="current_episode">
                                <?php if ($show['AIRING_STATUS'] != 'Upcoming') {?>
                                    <input type="hidden" value="Watching" name="user_status">
                                <?php } else { ?>
                                    <input type="hidden" value="Plan to Watch" name="user_status">
                                <?php } ?>
                                <button type="submit" class="btn btn-lg btn-primary mt-4">Add to list</button>
                            </form>
                        <?php } ?>
                        
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>

  <script src="includes/custom.js"></script>
  <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>