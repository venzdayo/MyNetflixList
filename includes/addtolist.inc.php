<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sh_id = $_POST["showId"];
    $c_ep = $_POST["current_episode"];
    $s_st = $_POST["user_status"];

    try {
        require_once 'dbh.inc.php';

        // ERROR HANDLERS
        $errors = [];

        // fetches user information
        $query = 'SELECT * FROM SHOWS WHERE SHOW_ID = :sh_id';
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':sh_id', $sh_id);
        $stmt->execute(); 

        $show = $stmt->fetch(PDO::FETCH_ASSOC);

        // checks if the user exists
        if (!$show) {
            $errors["show_doesnt_exist"] = 'Show does not exist.';
        }

        require_once 'config_session.inc.php';

        if ($errors) {
            $_SESSION["errors_add"] = $errors;

            header("Location: ../index.php");
            die();
        }

        var_dump($show);
        echo '<br>';
        var_dump($_SESSION);
        echo '<br>';


        $insertQuery = "INSERT INTO WATCHLIST(USER_ID, SHOW_ID, CURRENT_EPISODE, SHOW_STATUS) VALUES (:usid, :shid, :cep, :sst);";
        $stmt = $pdo->prepare($insertQuery);

        $stmt->bindParam(':usid', $_SESSION["user_id"]);
        $stmt->bindParam(':shid', $sh_id);
        $stmt->bindParam(':cep', $c_ep);
        $stmt->bindParam(':sst', $s_st);
        $stmt->execute();


        header("Location: ../index.php");
        $pdo = NULL; 
        $statement = NULL;

        die();


    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }

} else {
    header("Location: ../pages/login.php");
    die();
}

