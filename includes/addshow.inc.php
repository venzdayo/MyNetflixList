<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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

        $showInformation = [$title, $upImg, $airing_status, $season_no, $episode_no, $genre];
        foreach ($showInformation as $entry) { 
            var_dump($entry);
            echo '<br>';
            if ($entry === '') {
                $errors["empty"] = 'Fields cannot be empty.';
            }
        }
        // fetches all shows information for comparisons
        $query = "SELECT * FROM SHOWS";
        $stmt = $pdo->prepare($query);
        
        $stmt->execute();
        while ($shows = $stmt->fetch(PDO::FETCH_DEFAULT)) {
            if ($title == $shows['TITLE']) {
                if ($season_no == $shows['SEASON_NO']) { 
                    $errors['duplicate'] = 'This show and season already exists in the database.';
                }
            }
        }
        if ($airing_status == 'Upcoming' && $episode_no > 0) {
            $errors['upcoming'] = "Upcoming shows cannot have episodes.";
        }

        if (!isset($_FILES['image']) || !is_uploaded_file($_FILES['image']['tmp_name'])) {
            $errors['no_file'] = 'No image uploaded.';
        }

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

        if ($errors) {
            $_SESSION["errors_adminadd"] = $errors;
            echo 'errors';
            var_dump($errors);
            echo '<br>';
            echo 'test';
            header("Location: ../pages/adminIndex.php");
            die();
        }
        echo 'test<br>';
        
        # adds show information
        $editQuery = "INSERT INTO SHOWS (TITLE, IMAGE, AIRING_STATUS, SEASON_NO, EPISODE_NO, GENRE) VALUES (:title, :img, :astatus, :sn, :en, :genre)";
        $stmt = $pdo->prepare($editQuery);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':img', $filename);
        $stmt->bindParam(':astatus', $airing_status);
        $stmt->bindParam(':sn', $season_no);
        $stmt->bindParam(':en', $episode_no);
        $stmt->bindParam(':genre', $genre);
        $stmt->execute();
        echo 'test<br>';

        $_SESSION['adminadd_success'] = 'Show Successfully Added.';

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

