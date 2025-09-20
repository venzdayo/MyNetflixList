<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $username = $_POST["username"];
    $emailAddress = $_POST["emailAddress"];
    $passCode = $_POST["passCode"];
    $passCodeNew = $_POST["passCodeNew"];

    $userdata_array = [$username, $emailAddress];

    // NEED TO ADD EXCEPTIONS HERE FOR VARIABLE FORMATS

    try {
        require_once "dbh.inc.php";
        require_once 'config_session.inc.php';



        // ERROR HANDLERS
        $errors = [];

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

        // fetches user information
        $user = 'SELECT * FROM CUSTOMERS WHERE CUSTOMER_ID =  "'.$_SESSION["user_id"].'"';
        $userStatement = $pdo->prepare($user);
        
        $userStatement->execute(); 

        $userData = $userStatement->fetch(PDO::FETCH_ASSOC);


        // matches passwords
        $passcodeMatch = password_verify($passCode, $userData['PASSCODE']);
        if (!$passcodeMatch) {
            $errors["wrong_password"] = 'Incorrect password';
            echo 'wrong_password';
        }

        // checks for duplicate email addresses
        $EMAILquery = 'SELECT CUSTOMER_ID, EMAIL_ADDRESS FROM CUSTOMERS WHERE EMAIL_ADDRESS = :email';
        $EMAILstatement = $pdo->prepare($EMAILquery);
        
        $EMAILstatement->bindParam(':email', $emailAddress);
        $EMAILstatement->execute();
        

        $EMAILresult = $EMAILstatement->fetch(PDO::FETCH_ASSOC);
        // print_r($EMAILresult);
        // echo $_SESSION["user_id"];
        // echo $EMAILresult["CUSTOMER_ID"];
        // echo gettype($EMAILresult["CUSTOMER_ID"]);
        // echo gettype($_SESSION["user_id"]);
        // echo ($EMAILresult["CUSTOMER_ID"] != $_SESSION["user_id"]);
        // die();
        if ($EMAILresult && $EMAILresult["CUSTOMER_ID"] != $_SESSION["user_id"]) {
            $errors["email_taken"] = 'Email already taken by another user';
        }

        require_once 'config_session.inc.php';

        if ($errors) {
            $_SESSION["errors_edit"] = $errors;

            header("Location: ../pages/library.php");
            die();
        }

        // NO ERRORS CAUGHT

        if ($passCodeNew) {
            $passCode = $passCodeNew;
        }

        $query = "UPDATE CUSTOMERS SET USERNAME = :username, EMAIL_ADDRESS = :emailAddress,  PASSCODE = :passCode WHERE CUSTOMER_ID = ".$_SESSION['user_id'].";";

        $statement = $pdo->prepare($query);

        $options = ['cost'=>12];
        $pwdSecure = password_hash($passCode, PASSWORD_BCRYPT, $options);
        

        $statement -> bindParam(':username', $username);
        $statement -> bindParam(':emailAddress', $emailAddress);
        $statement -> bindParam(':passCode', $pwdSecure);

        $statement->execute();

        $_SESSION['edit_success'] = true;
        header("Location: ../pages/library.php");

        
        $pdo = NULL; 
        $statement = NULL;

        die();   


    } catch (PDOException $e) {
        die("Query Failed: " . $e->getMessage());
    }


} else {
    header("Location: ../pages/library.php");
}