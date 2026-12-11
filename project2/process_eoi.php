<?php
// Processes the application form (Zayan): cleans, validates and saves it in the eoi table
// Stop people opening this page directly without submitting the form
if (!isset($_POST["jobref"])) {
    header("Location: apply.php");
    exit();
}
require_once "settings.php";

// Removes spaces, slashes and HTML from user input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Read and clean every field from the form
$jobref = clean_input($_POST["jobref"]);
$firstname = clean_input($_POST["firstname"]);
$lastname = clean_input($_POST["lastname"]);
$dob = clean_input($_POST["dob"]);
$street = clean_input($_POST["streetaddress"]);
$suburb = clean_input($_POST["suburb"]);
$state = clean_input($_POST["state"]);
$postcode = clean_input($_POST["postcode"]);
$phone = clean_input($_POST["phone"]);
$email = clean_input($_POST["email"]);
$otherskills = clean_input($_POST["otherskills"]);

// Radio buttons and checkboxes are only sent when they are selected
$gender = "";
if (isset($_POST["gender"])) {
    $gender = clean_input($_POST["gender"]);
}

$communication = 0;
$teamwork = 0;
$problem_solving = 0;
$digital = 0;
if (isset($_POST["skill_communication"])) {
    $communication = 1;
}
if (isset($_POST["skill_teamwork"])) {
    $teamwork = 1;
}
if (isset($_POST["skill_problem_solving"])) {
    $problem_solving = 1;
}
if (isset($_POST["skill_digital"])) {
    $digital = 1;
}

$errors = "";
// Validation rules. Each problem is added to the $errors list
if (!preg_match("/^[A-Za-z0-9]{5}$/", $jobref)) {
    $errors .= "<li>Job reference must be exactly 5 letters or numbers.</li>";
}
if (!preg_match("/^[A-Za-z]{1,20}$/", $firstname)) {
    $errors .= "<li>First name is required and can only have up to 20 letters.</li>";
}
if (!preg_match("/^[A-Za-z]{1,20}$/", $lastname)) {
    $errors .= "<li>Last name is required and can only have up to 20 letters.</li>";
}
if (!preg_match("/^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/", $dob)) {
    $errors .= "<li>Date of birth must be in dd/mm/yyyy format.</li>";
}
if ($gender != "Female" && $gender != "Male") {
    $errors .= "<li>Please choose a gender.</li>";
}
if (!preg_match("/^.{1,40}$/", $street)) {
    $errors .= "<li>Street address is required (up to 40 characters).</li>";
}
if (!preg_match("/^.{1,40}$/", $suburb)) {
    $errors .= "<li>Suburb or town is required (up to 40 characters).</li>";
}
if ($state != "VIC" && $state != "NSW" && $state != "QLD" && $state != "NT" && $state != "WA" && $state != "SA" && $state != "TAS" && $state != "ACT") {
    $errors .= "<li>Please choose a state.</li>";
}
if (!preg_match("/^[0-9]{4}$/", $postcode)) {
    $errors .= "<li>Postcode must be exactly 4 digits.</li>";
}
if (!preg_match("/^[0-9]{8,12}$/", $phone)) {
    $errors .= "<li>Phone number must be 8 to 12 digits.</li>";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors .= "<li>Please enter a valid email address.</li>";
}
if ($communication == 0 && $teamwork == 0 && $problem_solving == 0 && $digital == 0) {
    $errors .= "<li>Please tick at least one core skill.</li>";
}

$conn = mysqli_connect($host, $user, $pwd, $sql_db);

// Check the job reference really exists in the jobs table
if ($errors == "") {
    $result = mysqli_query($conn, "SELECT * FROM jobs WHERE job_ref = '$jobref'");
    if (mysqli_num_rows($result) == 0) {
        $errors .= "<li>The job reference $jobref does not exist.</li>";
    }
}

if ($errors == "") {
    // Create the eoi table if it does not exist yet
    $create = "CREATE TABLE IF NOT EXISTS eoi (
        EOInumber INT AUTO_INCREMENT PRIMARY KEY,
        job_ref CHAR(5) NOT NULL,
        first_name VARCHAR(20) NOT NULL,
        last_name VARCHAR(20) NOT NULL,
        dob VARCHAR(10) NOT NULL,
        gender VARCHAR(6) NOT NULL,
        street_address VARCHAR(40) NOT NULL,
        suburb VARCHAR(40) NOT NULL,
        state VARCHAR(3) NOT NULL,
        postcode CHAR(4) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(12) NOT NULL,
        skill_communication BOOLEAN,
        skill_teamwork BOOLEAN,
        skill_problem_solving BOOLEAN,
        skill_digital BOOLEAN,
        other_skills TEXT,
        status ENUM('New', 'Current', 'Final') DEFAULT 'New'
    )";
    mysqli_query($conn, $create);

    // Escape text before putting it in the SQL query
    $jobref = mysqli_real_escape_string($conn, $jobref);
    $firstname = mysqli_real_escape_string($conn, $firstname);
    $lastname = mysqli_real_escape_string($conn, $lastname);
    $street = mysqli_real_escape_string($conn, $street);
    $suburb = mysqli_real_escape_string($conn, $suburb);
    $email = mysqli_real_escape_string($conn, $email);
    $otherskills = mysqli_real_escape_string($conn, $otherskills);

    // Save the application. New EOIs start with the status New
    $sql = "INSERT INTO eoi (job_ref, first_name, last_name, dob, gender, street_address, suburb, state, postcode, email, phone, skill_communication, skill_teamwork, skill_problem_solving, skill_digital, other_skills)
            VALUES ('$jobref', '$firstname', '$lastname', '$dob', '$gender', '$street', '$suburb', '$state', '$postcode', '$email', '$phone', $communication, $teamwork, $problem_solving, $digital, '$otherskills')";
    mysqli_query($conn, $sql);
    // Get the EOI number the database gave this application
    $eoi_number = mysqli_insert_id($conn);
}
mysqli_close($conn);

$title = "Application result | Bayloom";
$page = "apply";
include "header.inc";
?>
    <main id="main-content">
        <section class="container result-box">
<?php
// Show a thank you message with the EOI number, or the list of errors
if ($errors == "") {
    echo "<p class=\"section-label\">Application received</p>";
    echo "<h1>Thank you, $firstname!</h1>";
    echo "<p>Your application for job <strong>$jobref</strong> has been saved.</p>";
    echo "<p class=\"eoi-number\">Your Expression of Interest number is <strong>$eoi_number</strong>.</p>";
    echo "<p>Keep this number. You can <a class=\"text-link\" href=\"track.php\">track your application</a> with it and your email.</p><p><a class=\"button\" href=\"index.php\">Back to home</a></p>";
} else {
    echo "<p class=\"section-label\">Please check your details</p>";
    echo "<h1>Your application was not sent</h1>";
    echo "<ul class=\"error-list\">$errors</ul>";
    echo "<p><a class=\"button\" href=\"apply.php\">Go back to the form</a></p>";
}
?>
        </section>
    </main>
<?php include "footer.inc"; ?>
