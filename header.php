<!DOCTYPE html>
<html lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Allergy Track</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');
    </style>

    <script src="https://kit.fontawesome.com/b9efdc598b.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css" >

    <?php
    if (isset($column_data) && sizeof($column_data) > 0 && isset($pie_data)) {
    ?>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', {'packages':['corechart', 'bar']});
        google.charts.setOnLoadCallback(drawChart);
        google.charts.setOnLoadCallback(drawPeiChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['מזון', 'מספר הפעמים שאכלתי', 'מספר הפעמים שחוותי תסמינים'],
                <?php
                foreach ($column_data as $column) { ?>
                    ['<?php echo $column['food_name'];?>', <?php echo $column['counter'];?>, <?php echo $column['symptoms'];?>],
                <?php
                }
                ?>

            ]);

            var options = {
                height:300
            };

            var chart = new google.charts.Bar(document.getElementById('columnchart_material'));

            chart.draw(data, google.charts.Bar.convertOptions(options));
        }

        function drawPeiChart() {

            var data = google.visualization.arrayToDataTable([
                ['שם התסמין', 'מספר'],
                <?php
                foreach ($pie_data as $row ) {
                    if ( isset($row['symptom_name']) && strlen($row['symptom_name']) > 0 ) {                    ?>
                ['<?php echo $row['symptom_name'];?>',    <?php echo $row['counter'];?>],
                <?php
                }
                }
                ?>

            ]);

            var options = {
            };

            var chart = new google.visualization.PieChart(document.getElementById('pei_material'));

            chart.draw(data, options);
        }
    </script>
    <?php
    }
    ?>

</head>
<body>
<div class="wrapper">
    <?php
    if (is_logged_in()){
    ?>
    <div style="margin-bottom: 30px;">
        <a href="main.php" class="title"><h1 class="logo">Allergy Track</h1></a>
        <table class="full-width">
            <tr>
                <td style="width: 50%;">
                    <a href="profile.php">
                        <i class="fa-solid fa-user profile"></i>
                    </a>
                    <h2 style="display: inline-block; margin-right: 10px;">שלום
                        <a href="profile.php" title="דף פרופיל">
                            <?php echo $_SESSION['first_name'];?>
                        </a>
                    </h2>
                </td>
                <td style="width: 50%; text-align: left;">
                    <a href="main.php" title="דף הבית">
                        <i class="fa-solid fa-house home"></i>
                    </a>
                    |
                    <a href="logout.php" title="התנתקות">
                        <i class="fa-solid fa-right-from-bracket logout"></i>
                    </a>
                </td>
            </tr>
        </table>
    </div>
    <?php
    }
    ?>


