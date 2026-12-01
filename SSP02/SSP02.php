<?php
/*
    CS2623 - Week 1
    SSP02 - Dynamic Design
    Uses reusable PHP include files.
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CS2623 SSP02: Rodgers</title>

    <!-- External CSS stylesheets -->
    <link rel="stylesheet" href="../SSP01/main.css">
    <link rel="stylesheet" href="CSS/table.css">
</head>

<body>

    <?php
        require_once __DIR__ . "/PHP/include_header.php";
    ?>

    <div id="page-wrapper">

        <?php
            require_once __DIR__ . "/PHP/include_leftNav.php";
        ?>

        <main id="ssp02-content">

            <?php
                require_once __DIR__ . "/PHP/include_topNav.php";
            ?>

            <h2>SSP02 - Dynamic Design</h2>

            <p>
                This page uses reusable PHP files
                and a loop to generate a weekly planner.
            </p>

            <?php
                require_once __DIR__ .
                    "/PHP/include_dynamic_content.php";
            ?>

        </main>
    </div>

    <?php
        require_once __DIR__ . "/PHP/include_footer.php";
    ?>

</body>
</html>
