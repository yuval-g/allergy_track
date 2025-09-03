<?php
include "inc/funcs.php";

if (is_logged_in() ){
    header("Location: main.php");
    exit;
}

include "header.php";
?>
<div style="margin-bottom: 30px;">
    <a href="index.php"><h1>Allergy Track</h1></a>
    <br>
    <h3 class="text-center">
        ברוכים הבאים לאתר
    </h3>
    <p>

    </p>
</div>
<div>
    <table class="full-width">
        <tr>
            <td class="text-center">
                <a href="login.php" class="button">התחברות</a>
            </td>
            <td class="text-center">
                <a href="registration.php" class="button">הרשמה</a>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center">
                <br><br>
                <img src="images/allergy-track.jpg" alt="" style="width: 250px">
            </td>
        </tr>
    </table>
</div>

<?php
include "footer.php";