<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $passCode = $_POST["passCodeDel"];

    try {
        require_once 'dbh.inc.php';
        require_once 'config_session.inc.php';

        // ERROR HANDLERS
        $errors = [];

        // checks for empty fields
        if (empty($passCode)) {
            $errors["input_empty"] = 'Please Enter Password';
        }

        // fetches user information
        $recordedPass = 'SELECT PASSCODE FROM USERS WHERE CUSTOMER_ID = '.$_SESSION["user_id"].';';
        $stmt = $pdo->prepare($recordedPass);
        
        $stmt->execute(); 

        $userData = $stmt->fetch();

        // checks if passwords match
        $passcodeMatch = password_verify($passCode, $userData['PASSCODE']);
        if ($userData && $passCode && !$passcodeMatch) {
            $errors["wrong_password"] = 'Incorrect password';
            echo 'wrong_password';
            
        }

        if ($errors) {
            $_SESSION["errors_delete"] = $errors;

            header("Location: ../pages/library.php");
            die();
        }

        $query = 'DELETE FROM USERS WHERE USER_ID = '.$_SESSION["user_id"].';';
        $statement = $pdo->prepare($query);

        $statement->execute();


        header("Location: ../pages/login.php?delete=success");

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