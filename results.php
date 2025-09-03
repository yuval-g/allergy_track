<?php
include "inc/funcs.php";

if (!is_logged_in() ){
    $_SESSION['error'] = "נא להתחבר למערכת";
    header("Location: login.php");
    exit;
}


$food_id = $_REQUEST['food_id'];
$symptom_id = $_REQUEST['symptom_id'];

$is_symptom = $_REQUEST['is_symptom'] === '1' ? $_REQUEST['is_symptom'] : NULL; // 1 => yes, 0 => no

$food = get_food();
$symptoms = get_symptoms();
$food_types = get_food_types();
//display_array($food_types);
$one_food = get_food_by_id( $food_id );
$food_type_id = $one_food['food_type_id'];
// מוסיפים את הדיווח של המשתמש לטבלת ההיסטוריה
$history_id = add_history_track( $_SESSION['user_id'], $food_id, $symptom_id, $is_symptom );

if (isset($is_symptom)) {
    // מקבלים 20 רשומות מההיסטוריה של המשתמש
    $symptoms_history = get_history_by_food_type_id($_SESSION['user_id'], $food_type_id );
    $num_of_symptoms = 0;
    foreach ($symptoms_history as $symptom) {
        if (isset($symptom['symptom_id'])) {
            $num_of_symptoms++;
        }
    }
    /*display_array($symptoms_history);
    if (sizeof($symptoms_history) === MIN_HISTORY_ROWS ) {
        for ($i = 0; $i < sizeof($food_types); $i++) {
            $food_types[$i]['count'] = 0;
            for ($j = 0; $j < sizeof($symptoms_history); $j++) {
                if (isset($symptoms_history[$j]['symptom_id']) ) {
                    if ($food_types[$i]['id'] == $symptoms_history[$j]['food_type_id']) {
                        $food_types[$i]['count']++;
                    }
                }
            }
        }
    }*/
}
//display_array($food_types);



// בודקים בטבלה symptoms_food אם אכו המזון הזה גורם לתסמונת שדווחה
//$food_symptoms = get_food_symptoms( $food_id );
// בודקים בטבלה history כמה משתמשים דיווח על הסימפטום לאחר שאכלו את סוג המזון. אפשר גם להציג גרף pie של כל הסימפטומים שדווח עבור מזון זה.
// מציגים את האלרגיות או הרגישויות של אותו סוג מזון

include "header.php";

$conclusion = null;
?>
<div>
    <h2>תוצאות</h2>
    <p>
        אכלת
        <strong><?php echo $one_food['food_name'];?></strong>
        <?php if ($is_symptom  === NULL ) { ?>
        ולא דיווחת על תסמינים. תודה על הדיווח.
        <?php
        } else { ?>
        והיה לך את התסמין הבא:
        <strong><?php echo $symptoms[($symptom_id - 1)]['symptom_name'];?></strong>
    <?php
        }
    ?>
    </p>
    <?php
    // אם המשתמש דיווח על סימפטום
    if (isset($is_symptom) ) {
        // אם בהיסטוריה של הדיווחים יש 20 רשומות
        if (isset($symptoms_history) && sizeof($symptoms_history) >= MIN_HISTORY_ROWS && isset($num_of_symptoms) ) {
            if ($num_of_symptoms > 0 ) {
                $intolerances = get_intolerances(); // [ ['id' => 1, 'intolerance_name' => 'לקטוז']]
                $percentage = $num_of_symptoms/MIN_HISTORY_ROWS; // 10/20
                $percentage_display = round($percentage*100, 1 );
                echo "אחוז המקרים:" . $percentage_display . "% <br>";
                // אנו עובדרים על כל ה 20 מזונות מאותו הסוג (לשמל מוצרי חלב) שאכלנו
                // שולפים את הרגישויות של כל מזון
                // וסופרים בשדה counter מה הרגישות הנפוצה ביותר
                // למשל יכול שיש 18 מזונות ששיש להם רגישות ללקטוז ו2 שיש להם רגישות לגלוטן
                foreach ($symptoms_history as $symptom) {
                    $food_intolerances = get_food_intolerances( $symptom['food_id'] );
                    //print_r( $food_intolerances );
                    foreach ($food_intolerances as $food_intolerance) {
                        $intolerance_id = $food_intolerance['id'];
                        for( $i = 0; $i < sizeof($intolerances); $i++ ) {
                            if ($intolerance_id == $intolerances[$i]['id']) {
                                $intolerances[$i]['counter'] += 1;
                            }
                        }
                    }
                }
                usort($intolerances, fn($a, $b) => $b['counter'] <=> $a['counter']);
                //display_array($intolerances);

                if ( $percentage < 0.5 ) {
                    $conclusion = "המערכת לא זיהתה רגישות לסוג המזון שאכלת";
                    echo "המערכת לא זיהתה רגישות לסוג המזון שאכלת";
                } else if ( $percentage >= 0.5 && $percentage < 0.75 ) {
                    echo "המערכת זיהתה רגישות כלשהי אבל לא באופן וודאי. אנו ממליצים להמשיך לעקוב.";
                    $conclusion = "המערכת זיהתה רגישות כלשהי אבל לא באופן וודאי. אנו ממליצים להמשיך לעקוב.";
                } else if ( $percentage >= 0.75 ) {
                    echo "המערכת זיהתה בסבירות גבוה שייתכן ויש לך רגישות ל";
                    echo '<strong>'.$intolerances[0]['intolerance_name'].'</strong> <br>';
                    echo 'אנו ממליצים לבדוק עם רופא';
                    $conclusion = "המערכת זיהתה בסבירות גבוה שייתכן ויש לך רגישות ל";
                    $conclusion .= '<strong>'.$intolerances[0]['intolerance_name'].'</strong> <br>';
                    $conclusion .= 'אנו ממליצים לבדוק עם רופא';
                }

                set_conclusion( $history_id, $conclusion );

            } else {

            }
        } else { ?>
        <p> כרגע אין עדין מספיק נתונים על מנת לתת לך המלצה. תודה על הדיווח.</p>
        <?php
        }
        ?>
    <?php
    }
    ?>
</div>
<?php
include "footer.php";