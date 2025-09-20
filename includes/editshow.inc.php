<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $s_id = $_POST["showId"];
    $title = $_POST['title'];
    $upImg = $_FILES['image'];
    $airing_status = $_POST['airingStatus'];
    $season_no = $_POST['seasonNumber'];
    $episode_no = $_POST['episodeNumber'];
    $genre = $_POST['genre'];


    try {
        require_once 'dbh.inc.php';
        require_once 'config_session.inc.php';

        // ERROR HANDLERS
        $errors = [];
        $img_upload = false;

        echo 'test <br>';

        // fetches show information
        $query = "SELECT * FROM SHOWS WHERE SHOW_ID = :sh_id";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':sh_id', $s_id);
        $stmt->execute();
        $show = $stmt->fetch(PDO::FETCH_ASSOC);

        echo 'test <br>';

        // checks if the watchlist entry exists
        if (!$show) {
            $errors["entry_doesnt_exist"] = 'Entry does not exist.';
        }
        if ($episode_no < 0) {
            $errors["episode_error"] = 'Invalid episode number. ';
        }
        if ($airing_status === 'Upcoming' && $episode_no > 0) {
            $errors["upcoming"] = 'Upcoming shows cannot have any episodes.';
        }
        $entries = [$s_id, $title, $airing_status, $season_no, $episode_no, $genre];
        foreach ($entries as $entry) { 
            echo $entry.'<br>';
            if ($entry === '') {
                $errors["empty"] = 'Fields cannot be empty.';
            }
        }

        if (isset($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
            // img info
            $imgName = $upImg['name'];
            $imgTmp = $upImg['tmp_name'];
            $imgSize = $upImg['size'];
            $imgError = $upImg['error'];

            $imgExttmp = explode('.', $imgName);
            $imgExt = strtolower(end($imgExttmp));
            $allowed = ['jpg', 'png', 'jpeg'];

            if (in_array($imgExt, $allowed)) {
                if ($imgError === 0) {
                    if ($imgSize > 20000) {
                        $titleconv = str_replace(' ', '_',$title);
                        $filename = strtolower($titleconv.'_s'.$season_no.'.'.$imgExt);
                        echo $filename;
                        echo '<br>';
                        $fileDestination = 'uploads/'.$filename;
                        echo $fileDestination;
                        $img_upload = true;
                    } else {
                        $errors['img_size'] = 'Poster Image cannot be any more than 20MB.';        
                    }
                } else {
                    $errors['img_error'] = 'There was an error uploading the image.';    
                }
            } else {
                $errors['inv_file'] = 'Poster images can only be in (jpg, jpeg, and png) extensions.';
            }
        } else {
            $filename = $show['IMAGE'];
        }

        if ($errors) {
            $_SESSION["errors_adminedit"] = $errors;
            echo 'errors';
            var_dump($errors);
            echo '<br>';
            echo 'test';
            header("Location: ../pages/adminIndex.php");
            die();
        }
        echo 'test<br>';

        # edits show information
        $editQuery = "UPDATE SHOWS SET TITLE = :title, IMAGE = :img, AIRING_STATUS = :astatus, SEASON_NO = :sn, EPISODE_NO = :en, GENRE = :genre WHERE SHOW_ID = :shid";
        $stmt = $pdo->prepare($editQuery);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':img', $filename);
        $stmt->bindParam(':astatus', $airing_status);
        $stmt->bindParam(':sn', $season_no);
        $stmt->bindParam(':en', $episode_no);
        $stmt->bindParam(':genre', $genre);
        $stmt->bindParam(':shid', $s_id);
        $stmt->execute();
        echo 'test<br>';

        # edits all show instances in watchlist database
        if ($airing_status == 'Upcoming' && $show['AIRING_STATUS'] != 'Upcoming') {
            $editQuery = "UPDATE WATCHLIST SET CURRENT_EPISODE = 0, SHOW_STATUS = 'Plan to Watch' WHERE SHOW_ID = :shid";
            $stmt = $pdo->prepare($editQuery);

            $stmt->bindParam(':shid', $s_id);
            $stmt->execute();
        }
        if ($episode_no < $show['EPISODE_NO']) {
            $editQuery = "UPDATE WATCHLIST SET CURRENT_EPISODE = :en WHERE SHOW_ID = :shid AND CURRENT_EPISODE = :cn";
            $stmt = $pdo->prepare($editQuery);

            $stmt->bindParam(':en', $episode_no);
            $stmt->bindParam(':shid', $s_id);
            $stmt->bindParam(':cn', $show['EPISODE_NO']);
            $stmt->execute();
        }

        $_SESSION['adminedit_success'] = 'Edit Success';
        if ($img_upload == true) {
            move_uploaded_file($imgTmp, $fileDestination);
        }
        header("Location: ../pages/adminIndex.php");
        $pdo = NULL; 
        $statement = NULL;

        die();


    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }

} else {
    header("Location: ../pages/adminIndex.php");
    die();
}

