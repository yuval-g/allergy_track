<?php
include "inc/funcs.php";

if (!is_logged_in() ){
    $_SESSION['error'] = "נא להתחבר למערכת";
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$history = get_history( $user_id );
$column_data = [];

foreach ($history as $row){
    if (array_key_exists( $row['food_id'], $column_data)){
        $column_data[$row['food_id']]['counter']++;
        if (isset($row['symptom_id'])) {
            $column_data[$row['food_id']]['symptoms']++;
        }
    } else {
        $column_data[$row['food_id']] = ['food_name' => $row['food_name'], 'counter' => 1];
        if (isset($row['symptom_id'])) {
            $column_data[$row['food_id']]['symptoms'] = 1;
        } else {
            $column_data[$row['food_id']]['symptoms'] = 0;
        }
    }
}

$pie_data = [];
foreach ($history as $row){
    if (array_key_exists( $row['symptom_id'], $pie_data)){
        $pie_data[$row['symptom_id']]['counter']++;
    } else {
        $pie_data[$row['symptom_id']] = ['counter' => 1, 'symptom_name' => $row['symptom_name']];
    }
}

//display_array($pie_data);





include "header.php";
?>

    <div style="display: flex; max-width: 600px; margin: 20px auto 50px auto;">
        <a href="report.php" class="home-button">
            <div class="link">
                מה אכלתי?
            </div>
            <div>
                <i class="fa-solid fa-utensils"></i>
            </div>
        </a>
        <a href="history.php" class="home-button">
            <div class="link">
                ההיסטוריה שלי
            </div>
            <i class="fa-solid fa-calendar-days"></i>
        </a>

    </div>
    <h3 class="text-center">מספר הפעמים שחווית סימפטומים לפי סוג מזון</h3>
    <div id="columnchart_material" style="direction: ltr"></div>
    <br>
    <h3 class="text-center">מספר הפעמים שחווית תסמין מסויים</h3>
    <div id="pei_material" style="direction: ltr"></div>


<?php
include "footer.php";