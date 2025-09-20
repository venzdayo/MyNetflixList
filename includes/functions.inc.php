<?php 
require_once 'dbh.inc.php';
$gPDO = $pdo;

function scrapeUserInfo($uid) {
    global $gPDO;
    $query = "SELECT * FROM USERS WHERE USER_ID = $uid";
    $stmt = $gPDO->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function scrapeShows() {
    global $gPDO;
    $query = "SELECT * FROM SHOWS ORDER BY TITLE, SEASON_NO";
    $stmt = $gPDO->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function scrapePercent($user_id) {
    global $gPDO;
    $query = "SELECT SHOW_STATUS, COUNT(SHOW_STATUS) AS COUNT, COUNT(*) * 100 / SUM(COUNT(*)) OVER() AS PERCENT FROM WATCHLIST WHERE USER_ID = $user_id GROUP BY SHOW_STATUS";
    $stmt = $gPDO->prepare($query);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $final = [];
    foreach ($result as $row) { 
        $final[$row['SHOW_STATUS']] = [$row['COUNT'], $row['PERCENT']];
    }
    return $final;
}

function scrapeWatchlistIDs($user_id, $status) {
    global $gPDO;
    if ($status === 'all') {
        $query = "SELECT W.SHOW_ID FROM WATCHLIST w JOIN SHOWS S ON S.SHOW_ID = W.SHOW_ID WHERE USER_ID = $user_id ORDER BY S.TITLE;";
    } else {
        $query = "SELECT W.SHOW_ID FROM WATCHLIST w JOIN SHOWS S ON S.SHOW_ID = W.SHOW_ID WHERE USER_ID = $user_id AND SHOW_STATUS = '$status'";
    }
    $stmt = $gPDO->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_COLUMN);    
}

function scrapeWatchlistDetails($user_id, $show_id) {
    global $gPDO;
    $query = "SELECT * FROM WATCHLIST WHERE USER_ID = $user_id AND SHOW_ID = $show_id";
    $stmt = $gPDO->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);    
}

function scrapeShowDetails($show_id) {
    global $gPDO;
    $query = "SELECT * FROM SHOWS WHERE SHOW_ID = $show_id";
    $stmt = $gPDO->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);    
}