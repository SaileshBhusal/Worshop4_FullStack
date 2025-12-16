<?php

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

if ($name == "") {
    $errors["name"] = "Name is required";
}

if ($email == "") {
    $errors["email"] = "Email is required";
} 
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Invalid email format";
}

if ($password == "") {
    $errors["password"] = "Password is required";
} 
elseif (strlen($password) < 6) {
    $errors["password"] = "Password must be at least 6 characters";
}


if ($confirm_password == "") {
    $errors["confirm_password"] = "Please confirm your password";
} 
elseif ($password !== $confirm_password) {
    $errors["confirm_password"] = "Passwords do not match";
}


// 2. If no errors, save data
if (empty($errors)) {
$file = "users.json";


// If file does not exist, create it with empty array
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}


// Read JSON file
$json_data = file_get_contents($file);
if ($json_data === false) {
    $errors["file"] = "Error reading users file";
} else {
    $users = json_decode($json_data, true);
if (!is_array($users)) {
    $users = [];
}


// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);


// Create new user array
$new_user = [
"name" => $name,
"email" => $email,
"password" => $hashed_password
];


// Add user to array
$users[] = $new_user;


// Save back to JSON
if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
    $success = "Registration successful!";
// Clear form values
    $name = $email = $password = $confirm_password = "";
} else {
    $errors["file"] = "Error saving user data";
}
}
}

}

echo "<pre>";
if (!empty($success)) {
    echo "<h2>Success: $success</h2>";
}
if (!empty($errors)) {
    echo "<h2>Errors:</h2>";
    print_r($errors);
}
echo "</pre>";
echo '<p><a href="index.html">Back to form</a></p>';

?>
