<?php

// CS2623 - Week 7
// Exercise 19-01 - Regular Expressions

$username = "";
$email = "";
$phone = "";
$zip = "";
$url = "";

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Read the submitted form values.
    
$username = trim((string) filter_input(
    INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS
));

$email = trim((string) filter_input(
    INPUT_POST, "email", FILTER_SANITIZE_EMAIL
));

$phone = trim((string) filter_input(
    INPUT_POST, "phone", FILTER_SANITIZE_SPECIAL_CHARS
));

$zip = trim((string) filter_input(
    INPUT_POST, "zip", FILTER_SANITIZE_SPECIAL_CHARS
));

$url = trim((string) filter_input(
    INPUT_POST, "url", FILTER_SANITIZE_URL
));


    // Username: 3-20 letters or digits.
    if (strlen($username) > 20 ||
        !preg_match('/^[a-zA-Z0-9]{3,20}$/', $username)) {
        $errors[] = "Username must have 3-20 letters or numbers.";
    }

    // Validate email address.
    if (strlen($email) > 254 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    // Validate US phone number.
    $phonePattern =
        '/^(\([0-9]{3}\)|[0-9]{3})[-. ]?[0-9]{3}[-. ]?[0-9]{4}$/';

    if (strlen($phone) > 20 ||
        !preg_match($phonePattern, $phone)) {
        $errors[] = "Enter a valid US phone number.";
    }

    // ZIP: 12345 or 12345-6789.
    if (strlen($zip) > 10 ||
        !preg_match('/^[0-9]{5}(-[0-9]{4})?$/', $zip)) {
        $errors[] = "Enter a valid ZIP code.";
    }

    // Validate website URL.
    if (strlen($url) > 2048 ||
        !filter_var($url, FILTER_VALIDATE_URL) ||
        !preg_match('/^https?:\/\//i', $url)) {
        $errors[] = "Enter a valid website URL including https://.";
    }

    $success = (count($errors) === 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>SSP10 - Exercise 19-01</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 750px;
            margin: 30px auto;
            padding: 20px;
            line-height: 1.6;
        }

        h1, h2 {
            color: #1B2A6B;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input {
            display: block;
            width: 95%;
            padding: 8px;
            margin-top: 5px;
        }

        button {
            margin-top: 20px;
            padding: 10px 18px;
        }

        .error {
            color: #B00020;
        }

        .success {
            color: #187339;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #AAAAAA;
            padding: 10px;
            text-align: left;
            overflow-wrap: anywhere;
        }
    </style>
</head>

<body>

<main>

    <h1>SSP10 - Exercise 19-01</h1>
    <h2>Regular Expressions and Validation</h2>

    <p>Enter information in the form below.</p>

    <?php foreach ($errors as $message): ?>
        <p class="error">
            <?php
            echo htmlspecialchars($message, ENT_QUOTES, "UTF-8");
            ?>
        </p>
    <?php endforeach; ?>

    <form method="post" action="ex19-01.php" novalidate>

        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               maxlength="20" required
               value="<?php echo htmlspecialchars(
                   $username, ENT_QUOTES, 'UTF-8'
               ); ?>">

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               maxlength="254" required
               value="<?php echo htmlspecialchars(
                   $email, ENT_QUOTES, 'UTF-8'
               ); ?>">

        <label for="phone">US Phone Number</label>
        <input type="text" id="phone" name="phone"
               maxlength="20" required
               placeholder="555-867-5309"
               value="<?php echo htmlspecialchars(
                   $phone, ENT_QUOTES, 'UTF-8'
               ); ?>">

        <label for="zip">ZIP Code</label>
        <input type="text" id="zip" name="zip"
               maxlength="10" required
               placeholder="73101"
               value="<?php echo htmlspecialchars(
                   $zip, ENT_QUOTES, 'UTF-8'
               ); ?>">

        <label for="url">Website URL</label>
        <input type="url" id="url" name="url"
               maxlength="2048" required
               placeholder="https://www.example.com"
               value="<?php echo htmlspecialchars(
                   $url, ENT_QUOTES, 'UTF-8'
               ); ?>">

        <button type="submit">Validate Information</button>

    </form>

    <?php if ($success): ?>

        <h2 class="success">Validation Successful!</h2>

        <table>
            <thead>
                <tr>
                    <th scope="col">Field</th>
                    <th scope="col">Submitted Value</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $results = [
                    "Username" => $username,
                    "Email" => $email,
                    "Phone" => $phone,
                    "ZIP Code" => $zip,
                    "URL" => $url
                ];

                foreach ($results as $field => $value) {
                    echo "<tr>";
                    echo "<th scope=\"row\">" .
                        htmlspecialchars($field, ENT_QUOTES, "UTF-8") .
                        "</th>";
                    echo "<td>" .
                        htmlspecialchars($value, ENT_QUOTES, "UTF-8") .
                        "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

    <?php endif; ?>

    <p>
        <a href="../index.html">Back to SSP10 Homepage</a>
    </p>

</main>

</body>
</html>
