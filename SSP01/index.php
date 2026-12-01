<?php
/*
    CS2623 - Week 1
    SSP01 - Basic Webpage
    Author: Rodgers, Joshua
*/
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="author" content="Rodgers, Joshua">

    <meta name="description"
          content="CS2623 Server-Side Programming - SSP01">

    <meta name="keywords"
          content="PHP, server-side, CS2623, OCCC">

    <title>CS2623 SSP01: Rodgers</title>

    <!-- External stylesheet -->
    <link rel="stylesheet" href="main.css">
</head>

<body>

    <!-- Website header -->
    <header>
        <h1>CS2623 Server-Side Programming</h1>
        <p>Week 1 - SSP01 Basic Webpage</p>
    </header>

    <!-- Navigation to the SSP assignments -->
    <nav id="top-nav" aria-label="Main navigation">

        <a href="../SSP01/index.php">Home</a>
        <a href="../SSP02/SSP02.php">SSP02</a>
        <a href="../SSP03/SSP03.php">SSP03</a>
        <a href="../SSP04/SSP04.php">SSP04</a>
        <a href="../SSP05/SSP05.php">SSP05</a>
        <a href="../SSP06/SSP06.php">SSP06</a>
        <a href="../SSP07/SSP07.php">SSP07</a>
        <a href="../SSP08/SSP08.php">SSP08</a>
        <a href="../SSP09/SSP09.php">SSP09</a>
        <a href="../SSP10/index.html">SSP10</a>
        <a href="../SSP11/SSP11.php">SSP11</a>
        <a href="../SSP12/SSP12.php">SSP12</a>

    </nav>

    <!-- Main page content -->
    <main>

        <h2>Welcome to SSP01</h2>

        <p>
            This webpage demonstrates basic HTML5,
            external CSS, and PHP output.
        </p>

        <h3>HTML Output</h3>

        <p>Hello World (HTML)</p>

        <h3>PHP Output</h3>

        <p>
            <?php
                // Escape special HTML characters.
                echo htmlspecialchars(
                    '<p>Hello World (PHP Testing)</p>',
                    ENT_QUOTES,
                    'UTF-8'
                );
            ?>
        </p>

    </main>

    <!-- Website footer -->
    <footer>
        <p>
            Disclaimer: Oklahoma City Community College
            does not necessarily endorse the content or
            the respective links of this web page.
        </p>
    </footer>

</body>
</html>
