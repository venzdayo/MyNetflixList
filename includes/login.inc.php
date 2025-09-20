<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emailAddress = $_POST["emailAddress"];
    $passCode = $_POST["passCode"];
    $userdata_array = [$emailAddress, $passCode];
    $path = $_POST["path"];

    try {
        require_once 'dbh.inc.php';

        // ERROR HANDLERS
        $errors = [];

        if ($emailAddress === 'admin@admin.com') {
            if ($passCode === 'admin') {
                header('Location: ../pages/adminIndex.php');
                die();
            } else {
                $err['admin'] = 'Wrong Admin Password';
                $_SESSION["errors_login"] = $err;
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

        // fetches user information
        $user = 'SELECT * FROM USERS WHERE EMAIL_ADDRESS = :email';
        $userStatement = $pdo->prepare($user);
        
        $userStatement->bindParam(':email', $emailAddress);
        $userStatement->execute(); 

        $userData = $userStatement->fetch(PDO::FETCH_ASSOC);

        // checks if the user exists
        if (!$userData) {
            $errors["incorrect_email"] = 'Incorrect or unregistered email address';
        }
        // checks if passwords match
        $passcodeMatch = password_verify($passCode, $userData['PASSCODE']);
        if ($userData && !$passcodeMatch) {
            $errors["wrong_password"] = 'Incorrect password';
            echo 'wrong_password';
        }

        require_once 'config_session.inc.php';

        if ($errors) {
            $_SESSION["errors_login"] = $errors;

            header("Location: ../index.php");
            die();
        }
        $newSessionID = session_create_id();
        $sessionID = $newSessionID . '-' . $userData['USER_ID'];
        session_id($sessionID);

        $_SESSION['user_id'] = $userData["USER_ID"];
        $_SESSION['username'] = htmlspecialchars($userData["USERNAME"]);

        $_SESSION['last_regeneration'] = time();

        header("Location: $path");

        echo $sessionID . '<br>';
        echo session_id() . '<br>';
        echo $_SESSION['user_id'] . '<br>';
        echo $_SESSION['username'] . '<br>';
        echo $userData['USER_ID'] . '<br>';
        echo $userData['PASSCODE'] . '<br>';
        echo $userData['USERNAME'] . '<br>';
        echo $userData['EMAIL_ADDRESS'] . '<br>';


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
