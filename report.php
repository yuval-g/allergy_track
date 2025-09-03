<?php
include "inc/funcs.php";

if (!is_logged_in() ){
    $_SESSION['error'] = "נא להתחבר למערכת";
    header("Location: login.php");
    exit;
}


include "header.php";
?>
    <div>
        <?php
if (!isset($_REQUEST['food_id'])) {
    ?>
        <h2>
            מה אכלתי?
        </h2>
    <?php
    if (isset($_SESSION['error'])) { ?>
        <div class="error">
            <?php
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
        </div>
    <?php
    }
    ?>
        <form action="report.php" method="get">
            <table>
                <tr>
                    <td>מזון:</td>
                    <td>
                        <?php
                        $food = get_food();
                        ?>
                        <select name="food_id">
                            <option value="0">בחירה</option>
                            <?php
                            foreach ( $food as $fd ) { ?>
                                <option value="<?php echo $fd['id'];?>">
                                    <?php echo $fd['food_name'];?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                    <td>
                        <input type="submit" class="button" value="המשך">
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <?php
} else {
    $food_id = $_REQUEST['food_id'];
    if ($food_id == 0 ) {
        header("Location: report.php");
        $_SESSION['error'] = "נא לבחור מזון";
        exit();
    }
    ?>
    <div>
        <h2>
            דיווח על תסמינים
        </h2>
    </div>
    <form action="results.php" method="get">
        <table>
            <tr>
                <td>האם היו תסמינים?</td>
                <td>
                    <input
                            type="radio"
                            name="is_symptom"
                            value="1"
                            onchange="toggle_symptom(1, this)">
                    כן

                    <input
                            type="radio"
                            name="is_symptom"
                            value="0"
                            onchange="toggle_symptom(0, this)"
                            checked >
                    לא
                </td>

            </tr>
            <tr id="symptom_tr" style="display: none;">
                <td>תסמין:</td>
                <td>
                    <?php
                    $symptoms = get_symptoms();
                    ?>
                    <select name="symptom_id">
                        <?php
                        foreach ( $symptoms as $sym ) { ?>
                            <option value="<?php echo $sym['id'];?>">
                                <?php echo $sym['symptom_name'];?>
                            </option>
                            <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" class="button" value="המשך">
                    <input type="hidden" name="food_id" value="<?php echo $food_id;?>">
                </td>
            </tr>
        </table>
    </form>
<?php }
    ?>

<?php
include "footer.php";