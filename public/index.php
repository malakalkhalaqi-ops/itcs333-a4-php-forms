
<?php

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';

$errors = [];

$success = isset($_GET['success']) && $_GET['success'] === '1';

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    $name = isset($_POST['name']) && is_string($_POST['name'])
        ? $_POST['name'] : '';

    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? $_POST['email'] : '';

    $message = isset($_POST['message']) && is_string($_POST['message'])
        ? $_POST['message'] : '';

    // Validate name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    // Validate email
    if (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Validate message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    // Redirect if all data is valid
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
        }

        form {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .success {
            color: green;
            background: #e5ffe5;
            padding: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>Contact / Registration Form</h1>

    <?php if ($success): ?>
        <p class="success">Your form was submitted successfully!</p>
    <?php endif; ?>

    <form method="POST" action="index.php">

        <label for="name">Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= escape($name) ?>"
        >

        <?php if (isset($errors['name'])): ?>
            <p class="error"><?= escape($errors['name']) ?></p>
        <?php endif; ?>


        <label for="email">Email:</label>
        <input
            type="text"
            id="email"
            name="email"
            value="<?= escape($email) ?>"
        >

        <?php if (isset($errors['email'])): ?>
            <p class="error"><?= escape($errors['email']) ?></p>
        <?php endif; ?>


        <label for="message">Message:</label>
        <textarea
            id="message"
            name="message"
            rows="5"
        ><?= escape($message) ?></textarea>

        <?php if (isset($errors['message'])): ?>
            <p class="error"><?= escape($errors['message']) ?></p>
        <?php endif; ?>


        <button type="submit">Submit</button>

    </form>

</body>
</html>
