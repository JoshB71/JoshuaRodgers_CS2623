<?php
/*
    CS2623 - Week 7
    SSP10 - Exercise 20-01
    Error Handling and Exceptions

    Apollo-compatible version (PHP 5.5)

    Demonstrates:
    1. PDO database error handling
    2. File handling with try/catch/finally
    3. A custom DatabaseException
    4. Multiple exception catch types
    5. Safe handling of null database objects
    6. America/Chicago timezone
    7. Safe HTML output
*/

// ------------------------------------
// Custom Database Exception
// ------------------------------------

class DatabaseException extends RuntimeException
{
    public function __construct(
        $message,
        $code = 0,
        Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

// ------------------------------------
// Default Values
// ------------------------------------

$databaseMessage = "";
$fileMessage = "";
$customMessage = "";
$nullsafeMessage = "";

$pdo = null;
$stmt = null;
$rows = array();

// ------------------------------------
// 1. PDO Database Error Handling
// ------------------------------------

try {

    /*
        This is a demonstration database.

        It is expected to fail if the
        sample database does not exist.

        The purpose is to demonstrate
        safe error handling.
    */

    $pdo = new PDO(
        "mysql:host=localhost;dbname=cs2623_week7_demo;charset=utf8mb4",
        "demo_user",
        "demo_password"
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    // Attempt a database query.

    try {

        $stmt = $pdo->prepare(
            "SELECT id, name FROM users WHERE active = :active"
        );

        $stmt->execute(
            array("active" => 1)
        );

        $rows = $stmt->fetchAll();

        $databaseMessage =
            "Database query completed successfully.";

    } catch (PDOException $e) {

        // Log the technical error.
        error_log(
            "Database query error: " . $e->getMessage()
        );

        // Only show a safe message to visitors.
        $databaseMessage =
            "A database error occurred. Please try again.";

    } finally {

        // Release the database statement.
        $stmt = null;
    }

} catch (PDOException $e) {

    // Log the failed connection.
    error_log(
        "Database connection error: " . $e->getMessage()
    );

    // Demonstrate custom exception handling.
    try {

        throw new DatabaseException(
            "Database unavailable",
            503,
            $e
        );

    } catch (DatabaseException $customError) {

        error_log(
            "Custom exception: " .
            $customError->getMessage()
        );

        $customMessage =
            "Custom DatabaseException was caught safely.";
    }

    $databaseMessage =
        "A database error occurred. Please try again.";
}

// ------------------------------------
// 2. File Error Handling
// ------------------------------------

$handle = false;
$data = "";

try {

    // Attempt to open a sample file.
    $filePath = __DIR__ . "/sample_data.txt";

    $handle = @fopen($filePath, "r");

    if ($handle === false) {

        throw new RuntimeException(
            "The sample file could not be opened."
        );
    }

    $data = fread($handle, 4096);

    if ($data === false) {

        throw new RuntimeException(
            "The sample file could not be read."
        );
    }

    $fileMessage =
        "File read completed successfully.";

} catch (PDOException $e) {

    // Separate catch blocks for PHP 5.5.
    error_log(
        "PDO resource error: " . $e->getMessage()
    );

    $fileMessage =
        "The requested resource is temporarily unavailable.";

} catch (RuntimeException $e) {

    // Handle file-related runtime exceptions.
    error_log(
        "File resource error: " . $e->getMessage()
    );

    $fileMessage =
        "The requested resource is temporarily unavailable.";

} finally {

    // Always close an opened file.
    if (is_resource($handle)) {
        fclose($handle);
    }
}

// ------------------------------------
// 3. Safe Database Object Handling
// ------------------------------------

/*
    PHP 8 uses the nullsafe operator:

    $result = $pdo?->query(...);

    PHP 5.5 does not support ?->.

    This version safely checks the object
    before trying to use its methods.
*/

$result = null;
$firstRow = null;

if ($pdo instanceof PDO) {

    try {

        $result = $pdo->query(
            "SELECT id, name FROM users LIMIT 1"
        );

    } catch (PDOException $e) {

        error_log(
            "Safe query error: " . $e->getMessage()
        );

        $result = null;
    }
}

if ($result instanceof PDOStatement) {

    $firstRow = $result->fetch(
        PDO::FETCH_ASSOC
    );
}

if ($firstRow === null || $firstRow === false) {

    $nullsafeMessage =
        "No database result was available. " .
        "The missing database object was handled safely.";

} else {

    $nullsafeMessage =
        "Database results were retrieved successfully.";
}

// ------------------------------------
// 4. Custom Exception Status
// ------------------------------------

if ($customMessage === "") {

    $customMessage =
        "Custom DatabaseException class is available.";
}

// ------------------------------------
// 5. America/Chicago Timezone
// ------------------------------------

$now = new DateTime(
    "now",
    new DateTimeZone("America/Chicago")
);

$currentTime = $now->format(
    "Y-m-d H:i:s T"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>SSP10 - Exercise 20-01</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            max-width: 850px;
            margin: 30px auto;
            padding: 20px;
            line-height: 1.6;
            background-color: #F5F5F5;
        }

        h1, h2 {
            color: #1B2A6B;
        }

        section {
            background-color: #FFFFFF;
            border: 1px solid #CCCCCC;
            padding: 20px;
            margin: 18px 0;
        }

        p {
            margin: 10px 0;
        }

        .info {
            color: #333333;
        }

        .success {
            color: #187339;
        }

        a {
            color: #006B7D;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #AAAAAA;
            padding: 10px;
            text-align: left;
        }

    </style>

</head>

<body>

<main>

    <h1>SSP10 - Exercise 20-01</h1>

    <h2>Error Handling and Exceptions</h2>

    <p>
        This page demonstrates safe PHP error handling.
        Technical error details are logged rather
        than displayed to website visitors.
    </p>

    <section>

        <h2>1. Database Error Handling</h2>

        <p class="info">
            <?php
            echo htmlspecialchars(
                $databaseMessage,
                ENT_QUOTES,
                "UTF-8"
            );
            ?>
        </p>

        <?php if (!empty($rows)): ?>

            <table>

                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($rows as $row): ?>

                        <tr>
                            <td>
                                <?php
                                echo htmlspecialchars(
                                    (string)$row["id"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    (string)$row["name"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    </section>

    <section>

        <h2>2. File Error Handling</h2>

        <p class="info">
            <?php
            echo htmlspecialchars(
                $fileMessage,
                ENT_QUOTES,
                "UTF-8"
            );
            ?>
        </p>

        <p>
            File operations use try, catch,
            and finally for safe cleanup.
        </p>

    </section>

    <section>

        <h2>3. Custom Exception Handling</h2>

        <p class="info">
            <?php
            echo htmlspecialchars(
                $customMessage,
                ENT_QUOTES,
                "UTF-8"
            );
            ?>
        </p>

        <p>
            DatabaseException extends RuntimeException
            and preserves the original exception.
        </p>

    </section>

    <section>

        <h2>4. Safe Database Object Handling</h2>

        <p class="info">
            <?php
            echo htmlspecialchars(
                $nullsafeMessage,
                ENT_QUOTES,
                "UTF-8"
            );
            ?>
        </p>

        <p>
            Object availability is checked before
            accessing database methods.
        </p>

    </section>

    <section>

        <h2>5. Server Time</h2>

        <p class="success">
            <?php
            echo htmlspecialchars(
                $currentTime,
                ENT_QUOTES,
                "UTF-8"
            );
            ?>
        </p>

        <p>Timezone: America/Chicago</p>

    </section>

    <p>
        <a href="../index.html">
            Back to SSP10 Homepage
        </a>
    </p>

</main>

</body>

</html>
