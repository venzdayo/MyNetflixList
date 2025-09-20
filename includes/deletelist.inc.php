<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sh_id = $_POST["showId"];
    $path = $_POST["path"];

    try {
        require_once 'dbh.inc.php';
        require_once 'config_session.inc.php';

        // ERROR HANDLERS
        $errors = [];
        $_SESSION["errors_delete"] = [];

        // fetches watchlist show information
        $query = 'SELECT * FROM WATCHLIST WHERE SHOW_ID = :sh_id AND USER_ID = :usid';
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':sh_id', $sh_id);
        $stmt->bindParam(':usid', $_SESSION["user_id"]);
        $stmt->execute(); 
        
        echo $sh_id . ' show_id <br>';
        echo $_SESSION["user_id"] . ' uid <br>';

        $wlEntry = $stmt->fetch(PDO::FETCH_ASSOC);

        // checks if the watchlist entry exists
        if (!$wlEntry) {
            $errors["entry_doesnt_exist"] = 'Entry does not exist.';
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


        $deleteQuery = 'DELETE FROM WATCHLIST WHERE SHOW_ID = :sh_id AND USER_ID = :usid';
        $stmt = $pdo->prepare($deleteQuery);

        $stmt->bindParam(':sh_id', $sh_id);
        $stmt->bindParam(':usid', $_SESSION["user_id"]);
        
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

