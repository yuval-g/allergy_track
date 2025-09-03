<?php
include "inc/funcs.php";
include "header.php";

// check if the login form was submitted
if (isset($_REQUEST["email"]) && isset($_REQUEST["password"])) {
    $email = $_REQUEST["email"];
    $password = $_REQUEST["password"];
    $first_name = $_REQUEST["first_name"];
    $last_name = $_REQUEST["last_name"];
    $birthdate = $_REQUEST["birthdate"];
    registration($email, $password, $first_name, $last_name, $birthdate );
}

?>
    <div>
        <a href="index.php"><h1>Allergy Track</h1></a>
        <br>
        <h2 class="text-center">הרשמה</h2>
    </div>
    <div>
        <form action="registration.php" method="post">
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
                        <?php
                        if (isset($_SESSION["success"])) { ?>
                            <div class="success">
                                <?php echo $_SESSION["success"];
                                unset($_SESSION["success"]);
                                ?>
                                <a href="login.php">להתחברות</a>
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
                        <label for="first_name">שם פרטי</label>
                        <input type="text" name="first_name" id="first_name" placeholder="שם פרטי">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="last_name">שם משפחה</label>
                        <input type="text" name="last_name" id="last_name" placeholder="שם משפחה">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="birthdate">תאריך לידה </label>
                        <input type="date" name="birthdate" id="birthdate" placeholder="תאריך לידה ">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" value="הרשמה" class="button">
                    </td>
                </tr>
                <tr>
                    <td>
                        יש לך כבר חשבון?
                        <a href="login.php">להתחברות</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>

<?php
include "footer.php";