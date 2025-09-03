<div>
    <h3>סימפטומים ידועים:</h3>
    <?php
    if (sizeof($food_symptoms) > 0) { ?>
        <ul>
            <?php
            foreach ($food_symptoms as $food_symptom) { ?>
                <li><?php echo $food_symptom['symptom_name'];?></li>
                <?php
            } ?>
        </ul>
        <?php
    } else {
        echo '<p>לא ידוע על סימפטומים למזון זה</p>';
    }
    ?>
</div>
<div>
    <h3>אלרגיות אפשריות:</h3>
    <?php
    if (sizeof($food_intolerances) > 0) { ?>
        <ul>
            <?php
            foreach ($food_intolerances as $food_intolerance) { ?>
                <li><?php echo $food_intolerance['intolerance_name'];?></li>
                <?php
            } ?>
        </ul>
        <?php
    } else {
        echo '<p>לא ידוע על אלרגיות או רגישיות למזון זה</p>';
    }
    ?>
</div>