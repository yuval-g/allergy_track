<?php
session_start();

$db_host = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "allergy_track_db";
$conn = new mysqli($db_host, $db_username, $db_password, $db_name );
$conn->set_charset("utf8");

define('MIN_HISTORY_ROWS', 8 );

if ($conn->connect_errno) exit;


function login( $email, $password ) {
    global $conn;
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = MD5('$password')";
    $result = $conn->query($sql);
    // success
    if ( $result->num_rows === 1 ) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['first_name'] = $row['first_name'];
        $_SESSION['last_name'] = $row['last_name'];

        header("location: main.php");
        exit;
    } else { // failed
        $_SESSION["error"] = "ההתחברות נכשלה";
        header("location: login.php");
        exit;
    }
}

function registration( $email, $password, $first_name, $last_name, $birthdate ) {
    global $conn;
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    if ($result->num_rows === 0 ) {
        $insert = "INSERT INTO `users`(`email`, `password`, `first_name`, `last_name`, `birthdate`) 
                    VALUES ( '$email', MD5('$password'),'$first_name','$last_name', '$birthdate' )";
        $conn->query($insert);
        $_SESSION["success"] = "תודה על הרשמתך";
        header("location: registration.php");
        exit;
    } else {
        $_SESSION["error"] = "קיים משתמש עם הדואר האלקטרוני שהזנת";
        header("location: registration.php");
        exit;
    }

}

function is_logged_in() {
    if ( isset($_SESSION['user_id']) ) {
        return true;
    }
    return false;
}


function get_food() {
    global $conn;
    $sql = "SELECT * FROM food ORDER BY `food_name` ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_food_by_id( $food_id ) {
    global $conn;
    $sql = "SELECT * FROM food WHERE id = '$food_id'";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}


function get_symptoms() {
    global $conn;
    $sql = "SELECT * FROM symptoms";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_intolerances() {
    global $conn;
    $sql = "SELECT *, 0 AS counter FROM intolerances";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_food_types() {
    global $conn;
    $sql = "SELECT * FROM food_types";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// phpstorm
// visual studio code

function add_history_track( $user_id, $food_id, $symptom_id, $is_symptom ) {
    global $conn;
    // אני מוודא שאין רשומה כזו של אותו מזון, משתמש וסימפטום באותו היום
    if (isset($is_symptom)) {
        $select = "SELECT * FROM `history` 
               WHERE `user_id`=$user_id AND `food_id`=$food_id AND `symptom_id`=$symptom_id
               AND DATE(`created_at`)=CURRENT_DATE()";
    } else {
        $select = "SELECT * FROM `history` 
               WHERE `user_id`=$user_id AND `food_id`=$food_id AND `symptom_id` IS NULL
               AND DATE(`created_at`)=CURRENT_DATE()";
    }
    //echo $select;
    $result = $conn->query($select);
    if ($result->num_rows === 0) {
        $sql = "INSERT INTO `history` (`user_id`, `food_id`, `symptom_id`) 
                            VALUES ('$user_id', '$food_id', '$symptom_id')";
        if ( $is_symptom === NULL ) {
            $sql = "INSERT INTO `history` (`user_id`, `food_id`, `symptom_id`) 
                            VALUES ('$user_id', '$food_id', NULL)";
        }
        $conn->query($sql);
        return $conn->insert_id;
    }
    return 0;
}

function set_conclusion( $history_id, $conclusion ){
    global $conn;
    $sql = "UPDATE `history` SET `conclusion`='$conclusion' WHERE `id`=$history_id";
    $conn->query($sql);
}

//מחזירה את כל הרשומות בטבלה history לפי הסימפטום.
function get_history_by_food_type_id( $user_id, $food_type_id = null ) {
    global $conn;
    $select = "SELECT `history`.*, `food`.`food_type_id` 
               FROM `history` LEFT JOIN `food` ON `history`.`food_id` = `food`.`id` 
               WHERE `history`.`user_id`=$user_id AND `food`.`food_type_id`=$food_type_id ORDER BY `history`.`created_at` DESC LIMIT ".MIN_HISTORY_ROWS;
    $result = $conn->query($select);
    return $result->fetch_all(MYSQLI_ASSOC);
}


function get_food_intolerances( $food_id ) {
    global $conn;
    $sql = "SELECT `intolerances`.* FROM `intolerances_food` 
            LEFT JOIN `intolerances`
            ON `intolerances_food`.`intolerance_id` = `intolerances`.`id`
            WHERE `intolerances_food`.`food_id` = $food_id";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_food_symptoms( $food_id ){
    global $conn;
    $sql = "SELECT `symptoms`.* FROM `symptoms_food` 
            LEFT JOIN `symptoms`
            ON `symptoms_food`.`symptom_id` = `symptoms`.`id`
            WHERE `symptoms_food`.`food_id` = $food_id";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}


function get_history( $user_id) {
    global $conn;
    $select = "SELECT `history`.*, `food`.`food_name`, `food`.`food_type_id`, `symptoms`.`symptom_name` FROM `history` 
               LEFT JOIN `food` ON `history`.`food_id` = `food`.`id` 
               LEFT JOIN `symptoms` ON `history`.`symptom_id` = `symptoms`.`id` 
               WHERE `history`.`user_id`=$user_id ORDER BY `history`.`created_at` ASC LIMIT 100";
    $result = $conn->query($select);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function display_array( $array )
{
    echo '<div style="direction: ltr; text-align: left;">';
    foreach ( $array as $key => $row ) {
        print_r($row);
        echo "***********<br>";
    }
    echo '</div> <br>';

}