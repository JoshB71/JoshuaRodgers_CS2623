<?php
/*
    CS2623 SSP02 - Header Include
    Displays the website header.
*/

$serverName = isset($_SERVER["SERVER_NAME"])
    ? $_SERVER["SERVER_NAME"]
    : "Server-Side Programming";
?>

<header>
    <h1>
        CS2623
        <?php
        echo htmlspecialchars(
            $serverName,
            ENT_QUOTES,
            "UTF-8"
        );
        ?>
    </h1>

    <p>Week 1 - SSP02 Dynamic Design</p>
</header>
