<?php
require_once 'config.php'; // Database connection

// Helper function to clean input
function clean($v) {
    return trim(htmlspecialchars($v));
}

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<div style="padding:20px;color:red;">Method not allowed</div>';
    exit;
}

// Collect and validate inputs
$first_name   = clean($_POST['first_name'] ?? '');
$last_name    = clean($_POST['last_name'] ?? '');
$dob          = $_POST['dob'] ?? '';
$gender       = $_POST['gender'] ?? '';
$email        = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone        = clean($_POST['phone'] ?? '');
$address      = clean($_POST['address'] ?? '');
$city         = clean($_POST['city'] ?? '');
$state        = clean($_POST['state'] ?? '');
$zipcode      = clean($_POST['zipcode'] ?? '');
$category     = clean($_POST['category'] ?? 'General');
$qualification = clean($_POST['qualification'] ?? '');
$percentage   = is_numeric($_POST['percentage'] ?? null) ? (float)$_POST['percentage'] : null;

// Validation
$errors = [];
if (!$first_name) $errors[] = "First name is required.";
if (!$last_name)  $errors[] = "Last name is required.";
if (!$dob)        $errors[] = "Date of birth is required.";
if (!$gender)     $errors[] = "Gender is required.";
if (!$email)      $errors[] = "Valid email is required.";
if (!$phone)      $errors[] = "Phone number is required.";

if (!empty($errors)) {
    echo "<div style='padding:20px;background:#fee;border:1px solid #f99;color:#a00;'>";
    echo "<h3>Form Submission Error</h3><ul>";
    foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>";
    echo "</ul><a href='index.php'>Back to Form</a></div>";
    exit;
}

// Insert data into database
try {
    $stmt = $pdo->prepare("
        INSERT INTO applicants 
        (first_name, last_name, dob, gender, email, phone, address, city, state, zipcode, category, qualification, percentage)
        VALUES 
        (:first_name, :last_name, :dob, :gender, :email, :phone, :address, :city, :state, :zipcode, :category, :qualification, :percentage)
    ");

    $stmt->execute([
        ':first_name'   => $first_name,
        ':last_name'    => $last_name,
        ':dob'          => $dob,
        ':gender'       => $gender,
        ':email'        => $email,
        ':phone'        => $phone,
        ':address'      => $address,
        ':city'         => $city,
        ':state'        => $state,
        ':zipcode'      => $zipcode,
        ':category'     => $category,
        ':qualification'=> $qualification,
        ':percentage'   => $percentage
    ]);

    echo "
    <div style='padding:40px;text-align:center;background:#e6ffed;border:1px solid #b2f0c0;margin:50px auto;width:600px;'>
        <h2 style='color:#0a7b29;'>✅ Application Submitted Successfully!</h2>
        <p>Thank you, <strong>" . htmlspecialchars($first_name) . " " . htmlspecialchars($last_name) . "</strong>.</p>
        <p>We’ve recorded your MBBS application.</p>
        <a href='index.php' style='display:inline-block;margin-top:20px;padding:10px 20px;background:#0d6efd;color:#fff;text-decoration:none;border-radius:5px;'>Submit Another Application</a>
    </div>";
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "
        <div style='padding:30px;background:#fff3cd;border:1px solid #ffecb5;color:#856404;margin:40px auto;width:600px;'>
            <h4>⚠️ Duplicate Entry</h4>
            <p>An application with this email already exists.</p>
            <a href='index.php'>Go Back</a>
        </div>";
    } else {
        echo "
        <div style='padding:30px;background:#f8d7da;border:1px solid #f5c2c7;color:#842029;margin:40px auto;width:600px;'>
            <h4>Database Error</h4>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <a href='index.php'>Go Back</a>
        </div>";
    }
}
?>
