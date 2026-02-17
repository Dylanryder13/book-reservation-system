<?php
function validate_registration($pdo, $data) {
    $errors = [];

    // username
    $username = trim($data['username'] ?? '');
    if ($username === '') $errors[] = 'Username is required.';
    if ($username !== '' && strlen($username) > 50) $errors[] = 'Username must be at most 50 characters.';

    // full name
    $full_name = trim($data['full_name'] ?? '');
    if ($full_name === '') $errors[] = 'Full name is required.';

    // phone: numeric and 10 characters
    $phone = trim($data['phone'] ?? '');
    if ($phone === '' or !ctype_digit($phone) or strlen($phone) != 10) {
        $errors[] = 'Phone must be numeric and exactly 10 digits.';
    }

    // password: minimum 8 chars, must include letters and numbers + confirmation
    $password = $data['password'] ?? '';
    $confirm = $data['confirm_password'] ?? '';
    if ($password === '' or strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== '' && (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password))) $errors[] = 'Password must include at least one letter and one number.';
    if ($password !== $confirm) $errors[] = 'Password confirmation does not match.';

    // unique username
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT 1 FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Username is already taken.';
        }
    }

    return $errors;
}
?>
