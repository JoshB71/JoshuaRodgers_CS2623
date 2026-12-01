<?php
/*
    CS2623 SSP02 - Footer Include
    Shows the last modified date of the main script.
*/

// Get the timestamp of the requested PHP file.
$modifiedTime = filemtime(
    $_SERVER["SCRIPT_FILENAME"]
);

// Display the time using Central Time.
$lastModified = new DateTime(
    "@" . $modifiedTime
);

$lastModified->setTimezone(
    new DateTimeZone("America/Chicago")
);

$displayLastModified = $lastModified->format(
    "F j, Y, g:i a T"
);
?>

<footer>
    <p>
        Last modified:
        <?php
        echo htmlspecialchars(
            $displayLastModified,
            ENT_QUOTES,
            "UTF-8"
        );
        ?>
    </p>

    <p>
        Disclaimer: Oklahoma City Community College
        does not necessarily endorse the content or
        the respective links of this web page.
    </p>
</footer>
