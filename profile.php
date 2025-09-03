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
        <h2>דף פרופיל</h2>
    </div>
<?php
include "footer.php";
