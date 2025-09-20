<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $username = $_POST["username"];
    $emailAddress = $_POST["emailAddress"];
    $passCode = $_POST["passCode"];

    $userdata_array = [$username, $emailAddress, $passCode];

    // NEED TO ADD EXCEPTIONS HERE FOR VARIABLE FORMATS

    try {
        require_once "dbh.inc.php";

        // ERROR HANDLERS
        $errors = [];

        if ($emailAddress === 'admin@admin.com') {
            if ($passCode === 'admin') {
                $_SESSION["errors_signup"] = 'Cannot use admin information';
                header("Location: ../index.php");
                die();
            } else {
                $_SESSION["errors_signup"] = 'Cannot use admin email';
                header("Location: ../index.php");
                die();
            }

        }

        // checks for empty fields
        foreach ($userdata_array as $field) {
            if (empty($field)) {
                $errors["input_empty"] = 'Please fill in all fields';
                break;
            }
        }

        // checks for valid email
        if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
            $errors["invalid_email"] = 'Please enter a valid email address'; 
        }

        // checks for duplicate email addresses
        $EMAILquery = 'SELECT EMAIL_ADDRESS FROM USERS WHERE EMAIL_ADDRESS = :email';
        $EMAILstatement = $pdo->prepare($EMAILquery);
        
        $EMAILstatement->bindParam(':email', $emailAddress);
        $EMAILstatement->execute();

        $EMAILresult = $EMAILstatement->fetch(PDO::FETCH_ASSOC);
        if ($EMAILresult) {
            $errors["email_taken"] = 'Email already taken by another user';
        }

        require_once 'config_session.inc.php';

        if ($errors) {
            $_SESSION["errors_signup"] = $errors;
            header("Location: ../pages/signup.php");
            die();
        }

        // NO ERRORS CAUGHT

        $query = "INSERT INTO USERS(USERNAME, EMAIL_ADDRESS, PASSCODE) VALUES (:username, :emailAddress, :passCode);";

        $statement = $pdo->prepare($query);

        $options = ['cost'=>12];
        $pwdSecure = password_hash($passCode, PASSWORD_BCRYPT, $options);
        

        $statement -> bindParam(':username', $username);
        $statement -> bindParam(':emailAddress', $emailAddress);
        $statement -> bindParam(':passCode', $pwdSecure);

        $statement->execute();

        header("Location: ../pages/signup.php?signup=success");

        
        $pdo = NULL; 
        $statement = NULL;

        die();   


    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }


} else {
    header("Location: ../pages/signup.php");
}