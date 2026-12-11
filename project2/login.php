<?php
// Manager login (Hassan). Uses a prepared statement, password_verify and sessions
session_start();
require_once "settings.php";
$message = "";

if (isset($_POST["username"])) {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
    // Prepared statement: find the user safely without SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = mysqli_fetch_assoc($result);

    // Lockout: if the account is still locked, show how many minutes are left
    if ($row && $row["locked_until"] > time()) {
        $minutes = ceil(($row["locked_until"] - time()) / 60);
        $message = "Too many failed attempts. This account is locked for $minutes more minute(s).";
    // Correct password: reset the failed attempts and log the user in
    } elseif ($row && password_verify($password, $row["password"])) {
        $stmt = $conn->prepare("UPDATE users SET failed_attempts = 0, locked_until = 0 WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        // New session id after login for security
        session_regenerate_id(true);
        $_SESSION["username"] = $row["username"];
        header("Location: manage.php");
        exit();
    } else {
        $message = "Incorrect username or password.";
        if ($row) {
            // Wrong password: add one attempt. After 3 attempts lock the account for 5 minutes (300 seconds)
            $attempts = $row["failed_attempts"] + 1;
            $locked_until = 0;
            if ($attempts >= 3) {
                $attempts = 0;
                $locked_until = time() + 300;
                $message = "Too many failed attempts. This account is locked for 5 minutes.";
            }
            $stmt = $conn->prepare("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE username = ?");
            $stmt->bind_param("iis", $attempts, $locked_until, $username);
            $stmt->execute();
        }
    }
    mysqli_close($conn);
}

$title = "Manager login | Bayloom";
$page = "login";
include "header.inc";
?>
    <main id="main-content">
        <section class="container login-box">
            <p class="section-label">HR managers only</p>
            <h1>Manager login</h1>
            <?php
            if ($message != "") {
                echo "<p class=\"error-message\">$message</p>";
            }
            ?>
            <!-- Login form -->
            <form method="post" action="login.php" novalidate="novalidate">
                <p>
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username">
                </p>
                <p>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </p>
                <p><input class="button" type="submit" value="Log in"></p>
            </form>
            <p class="login-note">For security, an account is locked for 5 minutes after 3 wrong passwords.</p>
        </section>
    </main>
<?php include "footer.inc"; ?>
