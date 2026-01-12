<?php
// =======================================================
// === 1. DATABASE CONNECTION (Using your provided settings)
// =======================================================
$servername = "localhost"; 
$username = "root";       
$password = "";           
$dbname = "peter"; // Your specified database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// =======================================================
// === 2. FORM PROCESSING AND DATA INSERTION
// =======================================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2.1 Retrieve and Validate Inputs
    $password_input = $_POST['password'];
    $confirm_password_input = $_POST['confirm_password'];
    
    // Check if passwords match
    if ($password_input !== $confirm_password_input) {
        die("Error: Passwords do not match. Go back and check.");
    }
    
    // 2.2 Security: Hash the password (NEVER store plaintext)
    $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
    
    // 2.3 Sanitization: Prepare other inputs
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    // 2.4 Secure Insertion using Prepared Statements
    
    // SQL query: Using '?' placeholders. 
    // ENSURE your 'register' table has columns named 'email' and 'password'
    $sql = "INSERT INTO register (email, password) VALUES (?, ?)";

    // Prepare the statement
    if ($stmt = $conn->prepare($sql)) {
        
        // Bind parameters: 'ss' means both are strings
        $stmt->bind_param("ss", $email, $hashed_password);

        // Execute the statement
        if ($stmt->execute()) {
            echo "<h2>Registration successful!</h2>";
            echo "<p>Your account has been created for Cytti Homes.</p>";
            // Optional: Redirect the user to the login page
            // header("Location: 1login.html");
            // exit();
        } else {
            // Error during execution (e.g., duplicate email if column is UNIQUE)
            echo "Error inserting record: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();

    } else {
        // Error preparing the statement
        echo "Error preparing statement: " . $conn->error;
    }
    
    // Close the database connection
    $conn->close();

} else {
    // If the page is accessed directly
    echo "Access denied: Form must be submitted.";
}
?>