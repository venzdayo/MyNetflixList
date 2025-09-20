<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library</title>
    <link rel="stylesheet" href="../includes/main.css">
    <link rel="icon" type="image/x-icon" href="../includes/img/iconpng.png">
    <style>
        .form-floating label::after {
                    color: white !important;
                    background-color: #201F1D !important;
                }
        
        .card img {
            max-width: 500px !important;
            object-fit: cover !important;
            object-position: top;
        }

        .nav-link.active {
            background-color: #201F1D !important;
            border-color: #EBECE8 !important;
            border-bottom-color: #201F1D !important;;
            color: #EBECE8 !important;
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
                        <a class="nav-link text-light" href="library.php">Library</a>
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
                            <div class="modal-body bg-dark text-light">
                                Are you sure you want to log-out?
                            </div>
                            <div class="modal-footer bg-dark text-light">
                                <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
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
                                <input type="hidden" value="../pages/library.php" name="path">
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

    <?php if (!isset($_SESSION['user_id'])) {?>
      <div class="container bg-warning m-5 p-5 rounded-5">
        <h1 class="h1 text-light">Oops! You're not logged-in.</h1>
        <h5 class="p text-light">Please <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#exampleModal">log-in</a> or <a href="signup.php">sign-up</a> to view your personal library.</h5>
      </div>
    
    <?php } else { 
        require_once '../includes/functions.inc.php';
        $user = scrapeUserInfo($_SESSION['user_id']);
        $percent = scrapePercent($_SESSION['user_id']);
        $sum = 0;
        foreach ($percent as $p) {
            $sum += $p[0];
        }
        ?>

    <div class="container bg-warning py-5 mt-5 px-5 rounded-4 text-light">

        <div class="container d-flex justify-content-between align-items-baseline">
            <h1><?= $user[0]['USERNAME']; if ($user[0]['USERNAME'][-1] !== 's') { echo "'s";} ?> Library</h1>
            <h5>Total Shows: <?= $sum?></h5>
        </div>
        
        <div class="progress-stacked mx-3 my-3"  style="height: 30px">

            <?php if (isset($percent['Watching'])) { ?>

            <div class="progress" role="progressbar" aria-label="Watching" aria-valuenow="<?= $percent['Watching'][1] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $percent['Watching'][1] ?>%; height: 30px">
                <div class="progress-bar bg-success"></div>
            </div>

            <?php } if (isset($percent['Completed'])) { ?>

            <div class="progress" role="progressbar" aria-label="Completed" aria-valuenow="<?= $percent['Completed'][1] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $percent['Completed'][1] ?>%; height: 30px">
                <div class="progress-bar bg-info"></div>
            </div>

            <?php } if (isset($percent['On Hold'])) { ?>

            <div class="progress" role="progressbar" aria-label="On Hold" aria-valuenow="<?= $percent['On Hold'][1] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $percent['On Hold'][1] ?>%; height: 30px">
                <div class="progress-bar bg-danger"></div>
            </div>

            <?php } if (isset($percent['Dropped'])) { ?>

            <div class="progress" role="progressbar" aria-label="Dropped" aria-valuenow="<?= $percent['Dropped'][1] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $percent['Dropped'][1] ?>%; height: 30px">
                <div class="progress-bar bg-primary"></div>
            </div>

            <?php } if (isset($percent['Plan to Watch'])) { ?>

            <div class="progress" role="progressbar" aria-label="Plan to Watch" aria-valuenow="<?= $percent['Plan to Watch'][1] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $percent['Plan to Watch'][1] ?>%; height: 30px">
                <div class="progress-bar bg-light"></div>
            </div>

            <?php }?>
        </div>
        <div class="container h4 px-5">
            <ul>
                <li class="text-success">(<?php if (isset ($percent['Watching'])) {
                         echo $percent['Watching'][0];
                    } else { echo '0';}?>) <span class="text-light">Watching</span></li>
                <li class="text-info">(<?php if (isset ($percent['Completed'])) {
                         echo $percent['Completed'][0];
                    } else { echo '0';}?>) <span class="text-light">Completed</span></li>
                <li class="text-danger">(<?php if (isset ($percent['On Hold'])) {
                         echo $percent['On Hold'][0];
                    } else { echo '0';}?>) <span class="text-light">On Hold</span></li>
                <li class="text-primary">(<?php if (isset ($percent['Dropped'])) {
                         echo $percent['Dropped'][0];
                    } else { echo '0';}?>) <span class="text-light">Dropped</span></li>
                <li class="text-light">(<?php if (isset ($percent['Plan to Watch'])) {
                         echo $percent['Plan to Watch'][0];
                    } else { echo '0';}?>) <span class="text-light">Plan to Watch</span></li>
            </ul>
        </div>

        <?php
          
          if (isset($_SESSION['errors_edit'])) {
            echo "<div class='p-3 bg-secondary text-light mt-5 rounded'> Edit Error: ";
            foreach ($_SESSION['errors_edit'] as $error) {
                echo $error;
            }
            echo "</div>";
            unset($_SESSION['errors_edit']);
          }
    
        ?>

        <div class="container my-4">
            <ul class="nav nav-tabs h5 px-3" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">All</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="watching-tab" data-bs-toggle="tab" data-bs-target="#watching-tab-pane" type="button" role="tab" aria-controls="watching-tab-pane" aria-selected="false">Watching</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed-tab-pane" type="button" role="tab" aria-controls="completed-tab-pane" aria-selected="false">Completed</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="onhold-tab" data-bs-toggle="tab" data-bs-target="#onhold-tab-pane" type="button" role="tab" aria-controls="onhold-tab-pane" aria-selected="false">On Hold</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="dropped-tab" data-bs-toggle="tab" data-bs-target="#dropped-tab-pane" type="button" role="tab" aria-controls="dropped-tab-pane" aria-selected="false">Dropped</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="plantowatch-tab" data-bs-toggle="tab" data-bs-target="#plantowatch-tab-pane" type="button" role="tab" aria-controls="plantowatch-tab-pane" aria-selected="false">Plan to Watch</button>
                </li>
            </ul>
            <div class="tab-content bg-dark py-3" id="myTabContent">

                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                     <?php $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "all");
                    if (count($showIds) === 0) { ?>
                        <h3 class="h3 mx-4 my-3">List empty!</h3>
                    <?php } else { ?>
                    <table class="table table-dark table-hover" style="background-color: #171615 !important;">
                        <thead class="h5">
                            <tr>
                            <th scope="col"></th>
                            <th scope="col">Title</th>
                            <th scope="col">Genre(s)</th>
                            <th scope="col">Airing Status</th>
                            <th scope="col">Episodes</th>
                            <th scope="col">Status</th>
                            <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                                foreach ($showIds as $showId) { 
                                    $WLshow = scrapeWatchlistDetails($_SESSION['user_id'], $showId);
                                    $show = scrapeShowDetails($showId);
                                    ?>
                                <tr>
                                    <th scope="row"><img src="../includes/uploads/<?= $show[0]['IMAGE'] ?>" style="max-width: 100px;"></th>
                                    <td><?= $show[0]['TITLE'] ?> <?= $show[0]['SEASON_NO'] ?></td>
                                    <td><?= $show[0]['GENRE'] ?></td>
                                    <td><?= $show[0]['AIRING_STATUS'] ?></td>
                                    <td><?= $WLshow[0]['CURRENT_EPISODE'] ?>/<?= $show[0]['EPISODE_NO'] ?></td>
                                    <td><?= $WLshow[0]['SHOW_STATUS'] ?></td>
                                    <td><a class="link" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show[0]['SHOW_ID'] ?>">Edit</a>, <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#delete<?= $show[0]['SHOW_ID'] ?>">Delete</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php } ?>
                </div>

                <div class="tab-pane fade" id="watching-tab-pane" role="tabpanel" aria-labelledby="watching-tab" tabindex="0">
                    <?php $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "Watching");
                    if (count($showIds) === 0) { ?>
                        <h3 class="h3 mx-4 my-3">List empty!</h3>
                    <?php } else { ?>
                    <table class="table table-dark table-hover" style="background-color: #171615 !important;">
                        <thead class="h5">
                            <tr>
                            <th scope="col"></th>
                            <th scope="col">Title</th>
                            <th scope="col">Genre(s)</th>
                            <th scope="col">Airing Status</th>
                            <th scope="col">Episodes</th>
                            <th scope="col">Status</th>
                            <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                                foreach ($showIds as $showId) { 
                                    $WLshow = scrapeWatchlistDetails($_SESSION['user_id'], $showId);
                                    $show = scrapeShowDetails($showId);
                                    ?>
                                <tr>
                                    <th scope="row"><img src="../includes/uploads/<?= $show[0]['IMAGE'] ?>" style="max-width: 100px;"></th>
                                    <td><?= $show[0]['TITLE'] ?> <?= $show[0]['SEASON_NO'] ?></td>
                                    <td><?= $show[0]['GENRE'] ?></td>
                                    <td><?= $show[0]['AIRING_STATUS'] ?></td>
                                    <td><?= $WLshow[0]['CURRENT_EPISODE'] ?>/<?= $show[0]['EPISODE_NO'] ?></td>
                                    <td><?= $WLshow[0]['SHOW_STATUS'] ?></td>
                                    <td><a class="link" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show[0]['SHOW_ID'] ?>">Edit</a>, <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#delete<?= $show[0]['SHOW_ID'] ?>">Delete</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>    
                    <?php } ?>
                </div>

                <div class="tab-pane fade" id="completed-tab-pane" role="tabpanel" aria-labelledby="completed-tab" tabindex="0">
                    <?php $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "Completed");
                    if (count($showIds) === 0) { ?>
                        <h3 class="h3 mx-4 my-3">List empty!</h3>
                    <?php } else { ?>
                    <table class="table table-dark table-hover" style="background-color: #171615 !important;">
                        <thead class="h5">
                            <tr>
                            <th scope="col"></th>
                            <th scope=  "col">Title</th>
                            <th scope="col">Genre(s)</th>
                            <th scope="col">Airing Status</th>
                            <th scope="col">Episodes</th>
                            <th scope="col">Status</th>
                            <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                                foreach ($showIds as $showId) { 
                                    $WLshow = scrapeWatchlistDetails($_SESSION['user_id'], $showId);
                                    $show = scrapeShowDetails($showId);
                                    ?>
                                <tr>
                                    <th scope="row"><img src="../includes/uploads/<?= $show[0]['IMAGE'] ?>" style="max-width: 100px;"></th>
                                    <td><?= $show[0]['TITLE'] ?> <?= $show[0]['SEASON_NO'] ?></td>
                                    <td><?= $show[0]['GENRE'] ?></td>
                                    <td><?= $show[0]['AIRING_STATUS'] ?></td>
                                    <td><?= $WLshow[0]['CURRENT_EPISODE'] ?>/<?= $show[0]['EPISODE_NO'] ?></td>
                                    <td><?= $WLshow[0]['SHOW_STATUS'] ?></td>
                                    <td><a class="link" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show[0]['SHOW_ID'] ?>">Edit</a>, <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#delete<?= $show[0]['SHOW_ID'] ?>">Delete</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>   
                    <?php } ?>
                </div>

                <div class="tab-pane fade" id="onhold-tab-pane" role="tabpanel" aria-labelledby="onhold-tab" tabindex="0">
                    <?php $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "On Hold");
                    if (count($showIds) === 0) { ?>
                        <h3 class="h3 mx-4 my-3">List empty!</h3>
                    <?php } else { ?>
                    <table class="table table-dark table-hover" style="background-color: #171615 !important;">
                        <thead class="h5">
                            <tr>
                            <th scope="col"></th>
                            <th scope=  "col">Title</th>
                            <th scope="col">Genre(s)</th>
                            <th scope="col">Airing Status</th>
                            <th scope="col">Episodes</th>
                            <th scope="col">Status</th>
                            <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                                foreach ($showIds as $showId) { 
                                    $WLshow = scrapeWatchlistDetails($_SESSION['user_id'], $showId);
                                    $show = scrapeShowDetails($showId);
                                    ?>
                                <tr>
                                    <th scope="row"><img src="../includes/uploads/<?= $show[0]['IMAGE'] ?>" style="max-width: 100px;"></th>
                                    <td><?= $show[0]['TITLE'] ?> <?= $show[0]['SEASON_NO'] ?></td>
                                    <td><?= $show[0]['GENRE'] ?></td>
                                    <td><?= $show[0]['AIRING_STATUS'] ?></td>
                                    <td><?= $WLshow[0]['CURRENT_EPISODE'] ?>/<?= $show[0]['EPISODE_NO'] ?></td>
                                    <td><?= $WLshow[0]['SHOW_STATUS'] ?></td>
                                    <td><a class="link" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show[0]['SHOW_ID'] ?>">Edit</a>, <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#delete<?= $show[0]['SHOW_ID'] ?>">Delete</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>  
                    <?php } ?> 
                </div>

                <div class="tab-pane fade" id="dropped-tab-pane" role="tabpanel" aria-labelledby="dropped-tab" tabindex="0">
                    <?php $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "Dropped");
                    if (count($showIds) === 0) { ?>
                        <h3 class="h3 mx-4 my-3">List empty!</h3>
                    <?php } else { ?>
                    <table class="table table-dark table-hover" style="background-color: #171615 !important;">
                        <thead class="h5">
                            <tr>
                            <th scope="col"></th>
                            <th scope=  "col">Title</th>
                            <th scope="col">Genre(s)</th>
                            <th scope="col">Airing Status</th>
                            <th scope="col">Episodes</th>
                            <th scope="col">Status</th>
                            <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                                $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "Dropped");
                                foreach ($showIds as $showId) { 
                                    $WLshow = scrapeWatchlistDetails($_SESSION['user_id'], $showId);
                                    $show = scrapeShowDetails($showId);
                                    ?>
                                <tr>
                                    <th scope="row"><img src="../includes/uploads/<?= $show[0]['IMAGE'] ?>" style="max-width: 100px;"></th>
                                    <td><?= $show[0]['TITLE'] ?> <?= $show[0]['SEASON_NO'] ?></td>
                                    <td><?= $show[0]['GENRE'] ?></td>
                                    <td><?= $show[0]['AIRING_STATUS'] ?></td>
                                    <td><?= $WLshow[0]['CURRENT_EPISODE'] ?>/<?= $show[0]['EPISODE_NO'] ?></td>
                                    <td><?= $WLshow[0]['SHOW_STATUS'] ?></td>
                                    <td><a class="link" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show[0]['SHOW_ID'] ?>">Edit</a>, <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#delete<?= $show[0]['SHOW_ID'] ?>">Delete</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>   
                    <?php } ?>     
                </div>

                <div class="tab-pane fade" id="plantowatch-tab-pane" role="tabpanel" aria-labelledby="plantowatch-tab" tabindex="0">
                    <?php $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "Plan to Watch");
                        if (count($showIds) === 0) { ?>
                            <h3 class="h3 mx-4 my-3">List empty!</h3>
                    <?php } else { ?>
                    <table class="table table-dark table-hover" style="background-color: #171615 !important;">
                        <thead class="h5">
                            <tr>
                            <th scope="col"></th>
                            <th scope=  "col">Title</th>
                            <th scope="col">Genre(s)</th>
                            <th scope="col">Airing Status</th>
                            <th scope="col">Episodes</th>
                            <th scope="col">Status</th>
                            <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                                $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "Plan to Watch");
                                foreach ($showIds as $showId) { 
                                    $WLshow = scrapeWatchlistDetails($_SESSION['user_id'], $showId);
                                    $show = scrapeShowDetails($showId);
                                    ?>
                                <tr>
                                    <th scope="row"><img src="../includes/uploads/<?= $show[0]['IMAGE'] ?>" style="max-width: 100px;"></th>
                                    <td><?= $show[0]['TITLE'] ?> <?= $show[0]['SEASON_NO'] ?></td>
                                    <td><?= $show[0]['GENRE'] ?></td>
                                    <td><?= $show[0]['AIRING_STATUS'] ?></td>
                                    <td><?= $WLshow[0]['CURRENT_EPISODE'] ?>/<?= $show[0]['EPISODE_NO'] ?></td>
                                    <td><?= $WLshow[0]['SHOW_STATUS'] ?></td>
                                    <td><a class="link" role="button" data-bs-toggle="modal" data-bs-target="#edit<?= $show[0]['SHOW_ID'] ?>">Edit</a>, <a class="link" role="button" data-bs-toggle="modal" data-bs-target="#delete<?= $show[0]['SHOW_ID'] ?>">Delete</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>   
                    <?php } ?> 
                </div>

                <?php 
                $showIds = scrapeWatchlistIDs($_SESSION['user_id'], "all");
                foreach ($showIds as $showId) { 
                    $WLshow = scrapeWatchlistDetails($_SESSION['user_id'], $showId);
                    $show = scrapeShowDetails($showId);
                    ?>
                    <!-- Modal -->
                    <div class="modal fade" id="edit<?= $show[0]['SHOW_ID'] ?>" tabindex="-1" aria-labelledby="edit<?= $show[0]['SHOW_ID'] ?>Label" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h1 class="modal-title fs-5" id="edit<?= $show[0]['SHOW_ID'] ?>Label">Edit Entry</h1>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="../includes/editlist.inc.php" method="POST">
                                <input type="hidden" value="<?= $show[0]['SHOW_ID']?>" name="showId">
                                <input type="hidden" value="../pages/library.php" name="path">
                                <div class="modal-body bg-dark text-light">
                                <h1 class="modal-title fs-5 mb-3"><?= $show[0]['TITLE'].' Season '.$show[0]['SEASON_NO'] ?></h1>
                                    <div class="form-floating mb-3">
                                        <input autocomplete="off" type="number" min="0" max="<?= $show[0]['EPISODE_NO'] ?>" required value="<?= $WLshow[0]['CURRENT_EPISODE'] ?>" class="form-control bg-dark text-light" id="floatingNumber" placeholder="name@example.com" name="episodeNumber" oninput="matchOptions(<?=$show[0]['EPISODE_NO']?>)">
                                        <label for="floatingNumber" class="text-light">Current Episode</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <select class="form-select bg-dark text-light" id="floatingSelect" aria-label="Floating label select example" name="watchStatus">
                                            <option <?php if($WLshow[0]['SHOW_STATUS'] == 'Watching'){ echo'selected';}?> value="Watching">Watching</option>
                                            <option <?php if($WLshow[0]['SHOW_STATUS'] == 'Completed'){ echo'selected';}?> value="Completed">Completed</option>
                                            <option <?php if($WLshow[0]['SHOW_STATUS'] == 'On Hold'){ echo'selected';}?> value="On Hold">On Hold</option>
                                            <option <?php if($WLshow[0]['SHOW_STATUS'] == 'Dropped'){ echo'selected';}?> value="Dropped">Dropped</option>
                                            <option <?php if($WLshow[0]['SHOW_STATUS'] == 'Plan to Watch'){ echo'selected';}?> value="Plan to Watch">Plan to Watch</option>
                                        </select>
                                        <label for="floatingSelect" class="text-light">Watching Status</label>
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
                    <div class="modal fade" id="delete<?= $show[0]['SHOW_ID'] ?>" tabindex="-1" aria-labelledby="delete<?= $show[0]['SHOW_ID'] ?>Label" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h1 class="modal-title fs-5" id="delete<?= $show[0]['SHOW_ID'] ?>Label">Confirm Delete</h1>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="../includes/deletelist.inc.php" method="POST">
                                <input type="hidden" value="<?= $show[0]['SHOW_ID']?>" name="showId">
                                <input type="hidden" value="../pages/library.php" name="path">
                                <div class="modal-body bg-dark text-light">
                                    <h1 class="modal-title fs-5 mb-3"><?= $show[0]['TITLE'].' Season '.$show[0]['SEASON_NO'] ?></h1>
                                    <p>Are you sure you want to delete this entry?</p>
                                </div>
                                <div class="modal-footer bg-warning text-light">
                                    <button type="button" class="btn btn-gray-100 text-light" data-bs-dismiss="modal">Close</button>
                                    
                                    <button type="submit" class="btn btn-secondary">Delete Entry</button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>


                <?php } ?>

            </div>
        </div>
                

    </div>

    <?php } ?>


  <script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../includes/custom.js"></script>
</body>
</html>