<?php
include "inc/funcs.php";
include "header.php";

// check if the login form was submitted
if (isset($_REQUEST["email"]) && isset($_REQUEST["password"])) {
    $email = $_REQUEST["email"];
    $password = $_REQUEST["password"];
    login($email, $password);
}

?>
    <div>
        <a href="index.php"><h1>Allergy Track</h1></a>
        <br>
        <h2 class="text-center">התחברות</h2>
    </div>
    <div>
        <form action="login.php" method="post">
        <table class="full-width">
            <tr>
                <td>
                    <?php
                    if (isset($_SESSION['error'])) { ?>
                        <div class="error">
                            <?php echo $_SESSION['error'];
                            unset($_SESSION['error']);
                            ?>
                        </div>
                    <?php
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="email">דוא"ל</label>
                    <input type="email" name="email" id="email" placeholder="דואר אלקטרוני">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="password">סיסמה</label>
                    <input type="password" name="password" id="password" placeholder="סיסמה">
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="התחברות" class="button">
                </td>
            </tr>
            <tr>
                <td>
                    אין לך חשבון?
                    <a href="registration.php">להרשמה</a>
                </td>
            </tr>
        </table>
        </form>
    </div>

<?php
include "footer.php";