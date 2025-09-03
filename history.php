<?php
include "inc/funcs.php";

if (!is_logged_in() ){
    $_SESSION['error'] = "נא להתחבר למערכת";
    header("Location: login.php");
    exit;
}

$history = get_history( $_SESSION['user_id']);
$food_types = get_food_types();
include "header.php";
?>
    <div>
        <h2>היסטוריה</h2>

        <?php
        if (sizeof($history) > 0) {
            ?>
            <table class="data-table full-width">
                <tr>
                    <th>#</th>
                    <th>שם המזון</th>
                    <th>קטגוריה</th>
                    <th>סימפטום</th>
                    <th>תאריך</th>
                    <th>שעה</th>
                </tr>
            <?php
            $counter = 1;
            foreach ($history as $h) {
                $date = date('d/m/Y', strtotime($h['created_at']));
                $time = date('H:i', strtotime($h['created_at']));
                ?>
                <tr style="cursor: pointer" onclick="toggle_conclusion(<?php echo $h['id'] ?>)">
                    <td><?php echo $counter++; ?></td>
                    <td><?php echo $h['food_name']; ?></td>
                    <td><?php echo $food_types[ ($h['food_type_id'] - 1) ]['food_type_name']; ?></td>
                    <td><?php echo $h['symptom_name'] ? : '------'; ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $time; ?></td>
                </tr>
                <tr id="conclusion_<?php echo $h['id']?>" style="display: none;">
                    <td colspan="6">
                        <?php
                        if (isset($h['symptom_name'])) {
                            if (isset($h['conclusion']) && strlen($h['conclusion']) > 0 ) {
                                echo 'המלצה: ' . $h['conclusion'];
                            } else {
                                echo "אין מספיק נתונים.";
                            }
                        } else { ?>
                            לא דיווחת על תסמינים.
                        <?php
                        }
                        ?>
                    </td>
                </tr>
            <?php
            }
            ?>
            </table>
            <?php
        } else {

        }
        ?>
    </div>
<?php
include "footer.php";
