<?php
header("Content-Type: application/json");
header(("Access-Control-Allow-Origin: *"));

// Include your database connection file. This will establish $conn.
include 'connection-pdo.php';

// Get the username and password from the GET request
$username = $_GET['username'] ?? '';
$password = $_GET['password'] ?? '';

// Validate input (basic check)
if (empty($username) || empty($password)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Username and password are required.'
    ]);
    exit();
}

// SQL query to select user
// Make sure 'users' is the correct table name and 'user_username', 'user_password' are correct column names.
$sql = "SELECT * FROM users WHERE user_username = :username AND user_password = :password";

try {
    // Prepare the SQL statement
    $stmt = $conn->prepare($sql);

    // Bind parameters safely
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);

    // Execute the prepared statement
    $stmt->execute();

    // Fetch the result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        // User found - login successful
        echo json_encode([
            'status' => 'success',
            'message' => 'Login successful',
            'user' => $result // Consider removing sensitive data like password from $result before sending
        ]);
    } else {
        // User not found or invalid credentials
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid username or password'
        ]);
    }

} catch (PDOException $e) {
    // Catch any PDO exceptions during query execution (e.g., table not found, column not found)
    echo json_encode([
        'status' => 'error',
        'message' => 'Database query error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    // Catch any other unexpected exceptions
    echo json_encode([
        'status' => 'error',
        'message' => 'An unexpected server error occurred: ' . $e->getMessage()
    ]);
}
// No closing ?> tag is a good practice for pure PHP files.