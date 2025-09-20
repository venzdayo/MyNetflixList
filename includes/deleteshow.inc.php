<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $s_id = $_POST["showId"];
    $confirm = $_POST["confirm"];


    try {
        require_once 'dbh.inc.php';
        require_once 'config_session.inc.php';

        // ERROR HANDLERS
        $errors = [];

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
        if ($confirm != 'A1B2C3') {
            $errors["unconfirmed"] = 'Wrong confirmation code.';
        }

        if ($errors) {
            $_SESSION["errors_admindelete"] = $errors;
            echo 'errors';
            var_dump($errors);
            echo '<br>';
            echo 'test';
            header("Location: ../pages/adminIndex.php");
            die();
        }
        echo 'test<br>';

        # edits show information
        $deleteQuery = "DELETE FROM SHOWS WHERE SHOW_ID = :shid";
        $stmt = $pdo->prepare($deleteQuery);

        $stmt->bindParam(':shid', $s_id);
        $stmt->execute();
        echo 'test<br>';

        $_SESSION['admindelete_success'] = 'Deletion Success';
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

