<?php
$errors = [];
$success = "";
$name = $email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    if (empty($name)) {
        $errors["name"] = "Name is required";
    }

    if (empty($email)) {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 8 || !preg_match('/[\W]/', $password)) {
        $errors["password"] = "Password must be at least 8 characters and contain a special character";
    }

    if ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match";
    }

    if (empty($errors)) {

        $file = "users.json";

        if (!file_exists($file)) {
            $errors["file"] = "users.json file not found";
        } else {

            $jsonData = file_get_contents($file);

            if ($jsonData === false) {
                $errors["file"] = "Error reading JSON file";
            } else {

                $users = json_decode($jsonData, true);
                if (!is_array($users)) {
                    $users = [];
                }

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $users[] = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashedPassword
                ];

                if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                    $success = "Registration successful!";
                    $name = $email = "";
                } else {
                    $errors["file"] = "Error writing to JSON file";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="post">

    Name:<br>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <div class="error"><?php echo $errors["name"] ?? ""; ?></div>

    Email:<br>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <div class="error"><?php echo $errors["email"] ?? ""; ?></div>

    Password:<br>
    <input type="password" name="password">
    <div class="error"><?php echo $errors["password"] ?? ""; ?></div>

    Confirm Password:<br>
    <input type="password" name="confirm">
    <div class="error"><?php echo $errors["confirm"] ?? ""; ?></div>

    <br>
    <button type="submit">Register</button>
</form>

<?php if (isset($errors["file"])): ?>
    <div class="error"><?php echo $errors["file"]; ?></div>
<?php endif; ?>

</body>
</html>
