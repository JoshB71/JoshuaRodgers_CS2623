<?php
/*
    CS2623 SSP02 - Dynamic Content

    Generates a weekly study planner using a for loop.
    The loop runs from 1 through 7.
*/
?>

<!-- Dynamic weekly planner table -->
<table id="weekly-planner">

    <caption>
        CS2623 Weekly Planner - Joshua Rodgers
    </caption>

    <thead>
        <tr>
            <th scope="col">Day of Week</th>
            <th scope="col">Task</th>
            <th scope="col">Time (hrs.)</th>
        </tr>
    </thead>

    <tbody>

        <?php
        // Loop through seven days of the week.
        for ($counter = 1; $counter < 8; $counter++) {

            // Calculate half of the day number.
            $hours = number_format(
                $counter / 2,
                1
            );

            // Output the table row.
            echo "<tr>";

            echo "<td>" .
                htmlspecialchars(
                    (string)$counter,
                    ENT_QUOTES,
                    "UTF-8"
                ) .
                "</td>";

            echo "<td>Study for CS2623</td>";

            echo "<td>" .
                htmlspecialchars(
                    $hours,
                    ENT_QUOTES,
                    "UTF-8"
                ) .
                "</td>";

            echo "</tr>\n";
        }
        ?>

    </tbody>

</table>
