<?php
require_once 'dbh.inc.php';
$newPDO = $pdo;

function scrapeUser() {
    $uid = $_SESSION["user_id"];
    try {

        $query = 'SELECT * FROM USERS WHERE USER_ID = '.$uid.';';
        global $newPDO;
        $stmt = $newPDO->prepare($query);
        $stmt->execute();
        return $stmt->fetchall(PDO::FETCH_ASSOC);

    
    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }


}