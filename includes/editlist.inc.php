<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $epn = $_POST["episodeNumber"];
    $shst = $_POST["watchStatus"];
    $sh_id = $_POST["showId"];
    $path = $_POST["path"];

    try {
        require_once 'dbh.inc.php';
        require_once 'config_session.inc.php';

        // ERROR HANDLERS
        $errors = [];

        // fetches watchlist show information
        $query = 'SELECT * FROM WATCHLIST WHERE SHOW_ID = :sh_id AND USER_ID = :usid';
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':sh_id', $sh_id);
        $stmt->bindParam(':usid', $_SESSION["user_id"]);
        $stmt->execute(); 
        
        echo $sh_id . 'show_id <br>';
        echo $_SESSION["user_id"] . 'uid <br>';

        $wlEntry = $stmt->fetch(PDO::FETCH_ASSOC);

        // checks if the watchlist entry exists
        if (!$wlEntry) {
            $errors["entry_doesnt_exist"] = 'Entry does not exist.';
        }
        
        // fetches show information
        $query = 'SELECT * FROM SHOWS WHERE SHOW_ID = :sh_id';
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':sh_id', $sh_id);
        $stmt->execute(); 
        
        echo $sh_id . 'show_id <br>';
        echo $_SESSION["user_id"] . 'uid <br>';

        $showEntry = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($showEntry['EPISODE_NO'] < $epn || $epn < 0) {
            $errors["episode_error"] = 'Invalid episode number.';
        }

        if ($showEntry[0]['ARIRING_STATUS'] === 'Upcoming' && $epn !== 0) {
            $errors["upcoming"] = 'There are no episodes available yet for the specified upcoming show.';
        }

        if ($errors) {
            $_SESSION["errors_edit"] = $errors;
            echo 'errors';
            var_dump($errors);
            echo '<br>';
            echo 'test';
            print_r($wlEntry);
            header("Location: $path");
            die();
        }

        var_dump($wlEntry);
        echo '<br>';
        var_dump($_SESSION);
        echo '<br>';


        $insertQuery = "UPDATE WATCHLIST SET CURRENT_EPISODE = :e_num, SHOW_STATUS = :shst WHERE USER_ID = :usid AND SHOW_ID = :shid";
        $stmt = $pdo->prepare($insertQuery);

        $stmt->bindParam(':usid', $_SESSION["user_id"]);
        $stmt->bindParam(':shid', $sh_id);
        $stmt->bindParam(':e_num', $epn);
        $stmt->bindParam(':shst', $shst);
        $stmt->execute();


        header("Location: $path");
        $pdo = NULL; 
        $statement = NULL;

        die();


    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }

} else {
    header("Location: $path");
    die();
}

