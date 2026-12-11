<?php
// Track my application (Zayan). The EOI number and email must both match
require_once "settings.php";
$message = "";
$found = false;

if (isset($_POST["eoi_number"])) {
    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
    $eoi_number = mysqli_real_escape_string($conn, trim($_POST["eoi_number"]));
    $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
    $result = mysqli_query($conn, "SELECT * FROM eoi WHERE EOInumber = '$eoi_number' AND email = '$email'");
    // The EOI number is a number, not the job reference
    if (!is_numeric($eoi_number)) {
        $message = "Your EOI number is a number, like 2. It is not the job reference (like ED101).";
    } else if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $found = true;
    } else {
        $message = "We could not find an application with that EOI number and email.";
    }
    mysqli_close($conn);
}

$title = "Track your application | Bayloom";
$page = "apply";
include "header.inc";
?>
    <main id="main-content">
        <section class="container result-box">
            <p class="section-label">Already applied?</p>
            <h1>Track your application</h1>
            <p>Enter the EOI number you were given and the email you applied with. Your EOI number is shown after you apply, for example 2.</p>
            <?php
            if ($message != "") {
                echo "<p class=\"error-message\">$message</p>";
            }
            ?>
            <!-- Tracking form -->
            <form class="track-form" method="post" action="track.php" novalidate="novalidate">
                <p>
                    <label for="eoi_number">EOI number</label>
                    <input type="text" id="eoi_number" name="eoi_number" placeholder="e.g. 2">
                </p>
                <p>
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" placeholder="e.g. max.brown@example.com">
                </p>
                <p><input class="button" type="submit" value="Check status"></p>
            </form>
<?php
// Work out which step to highlight: New = 1, Current = 2, Final = 3
if ($found) {
    $step = 1;
    $note = "We have received your application and it is waiting to be reviewed.";
    if ($row["status"] == "Current") {
        $step = 2;
        $note = "Good news! Our HR team is reviewing your application now.";
    }
    if ($row["status"] == "Final") {
        $step = 3;
        $note = "Your application has reached the final stage. We will contact you by email.";
    }
    echo "<div class=\"track-result\">";
    echo "<h2>Hi " . $row["first_name"] . ", here is your application for " . $row["job_ref"] . "</h2>";
    echo "<ol class=\"tracker\">";
    $steps = array("New", "Current", "Final");
    for ($i = 0; $i < 3; $i++) {
        if ($i < $step) {
            echo "<li class=\"done\">" . $steps[$i] . "</li>";
        } else {
            echo "<li>" . $steps[$i] . "</li>";
        }
    }
    echo "</ol>";
    echo "<p>$note</p>";
    echo "</div>";
}
?>
        </section>
    </main>
<?php include "footer.inc"; ?>
