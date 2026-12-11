<?php
// Manager page. Only logged in HR managers can open it
session_start();
// Send people back to the login page if they are not logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
// Log out (Hassan): clear the session and go back to the login page
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
require_once "settings.php";
$conn = mysqli_connect($host, $user, $pwd, $sql_db);
$message = "";

// Change an EOI status (Asad). Checks the EOI exists first
if (isset($_POST["change_status"])) {
    $eoi_number = mysqli_real_escape_string($conn, trim($_POST["eoi_number"]));
    $status = $_POST["status"];
    if ($status != "New" && $status != "Current" && $status != "Final") {
        $status = "New";
    }
    $result = mysqli_query($conn, "SELECT * FROM eoi WHERE EOInumber = '$eoi_number'");
    if (mysqli_num_rows($result) == 0) {
        $message = "There is no EOI with that number.";
    } else {
        mysqli_query($conn, "UPDATE eoi SET status = '$status' WHERE EOInumber = '$eoi_number'");
        $message = "EOI $eoi_number has been changed to $status.";
    }
}

$confirm_jobref = "";
// Delete EOIs by job reference (Joud). First ask the manager to confirm
if (isset($_POST["delete"])) {
    $jobref = mysqli_real_escape_string($conn, trim($_POST["jobref"]));
    $result = mysqli_query($conn, "SELECT * FROM eoi WHERE job_ref = '$jobref'");
    $count = mysqli_num_rows($result);
    if ($count == 0) {
        $message = "There are no EOIs for job $jobref.";
    } else {
        $confirm_jobref = $jobref;
        $message = "Are you sure? This will permanently delete $count EOI(s) for job $jobref.";
    }
}

// The manager confirmed, so delete the EOIs for that job
if (isset($_POST["confirm_delete"])) {
    $jobref = mysqli_real_escape_string($conn, trim($_POST["jobref"]));
    $result = mysqli_query($conn, "SELECT * FROM eoi WHERE job_ref = '$jobref'");
    $count = mysqli_num_rows($result);
    mysqli_query($conn, "DELETE FROM eoi WHERE job_ref = '$jobref'");
    $message = "$count EOI(s) for job $jobref have been deleted.";
}

// Totals for the dashboard chart (Joud): all EOIs and EOIs per job
$total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM eoi");
$total_row = mysqli_fetch_assoc($total_result);
$total_eoi = $total_row["total"];
$job_result = mysqli_query($conn, "SELECT job_ref, COUNT(*) AS total FROM eoi GROUP BY job_ref ORDER BY job_ref");

// Sort order chosen by the manager. Only allowed column names are accepted
$sort = "EOInumber";
if (isset($_GET["sort"])) {
    $sort = $_GET["sort"];
}
if ($sort != "EOInumber" && $sort != "job_ref" && $sort != "first_name" && $sort != "last_name" && $sort != "status") {
    $sort = "EOInumber";
}

// Remember which list form was used so its Sort by box keeps the choice
$list = "";
if (isset($_GET["list"])) {
    $list = $_GET["list"];
}

// Build the query for the list the manager asked for (all, by job reference or by name)
$sql = "";
if (isset($_GET["list"])) {
    if ($_GET["list"] == "all") {
        $sql = "SELECT * FROM eoi ORDER BY $sort";
    }
    if ($_GET["list"] == "jobref") {
        $jobref = mysqli_real_escape_string($conn, trim($_GET["jobref"]));
        $sql = "SELECT * FROM eoi WHERE job_ref = '$jobref' ORDER BY $sort";
    }
    if ($_GET["list"] == "name") {
        $firstname = mysqli_real_escape_string($conn, trim($_GET["firstname"]));
        $lastname = mysqli_real_escape_string($conn, trim($_GET["lastname"]));
        $sql = "SELECT * FROM eoi WHERE first_name LIKE '%$firstname%' AND last_name LIKE '%$lastname%' ORDER BY $sort";
    }
}

$title = "Manage EOIs | Bayloom";
$page = "manage";
include "header.inc";
?>
    <main id="main-content">
        <section class="container manage-top">
            <p class="section-label">HR manager</p>
            <h1>Manage applications</h1>
            <p>Logged in as <strong><?php echo $_SESSION["username"]; ?></strong>. <a class="text-link" href="manage.php?logout=yes">Log out</a></p>
            <?php
            if ($message != "") {
                echo "<p class=\"info-message\">$message</p>";
            }
            if ($confirm_jobref != "") {
                echo "<form class=\"confirm-form\" action=\"manage.php\" method=\"post\">";
                echo "<input type=\"hidden\" name=\"jobref\" value=\"$confirm_jobref\">";
                echo "<input class=\"button button-danger\" type=\"submit\" name=\"confirm_delete\" value=\"Yes, delete them\">";
                echo " <a class=\"text-link\" href=\"manage.php\">Cancel</a>";
                echo "</form>";
            }
            ?>
        </section>

        <!-- Dashboard: chart of applications per job and status totals -->
        <section class="container dashboard">
            <div class="dash-panel">
                <h2>Applications by job</h2>
                <p class="dash-total"><?php echo $total_eoi; ?> applications in total</p>
<?php
if (mysqli_num_rows($job_result) == 0) {
    echo "<p>No applications yet.</p>";
}
// One bar for each job. The bar width is that job's share of all applications
while ($row = mysqli_fetch_assoc($job_result)) {
    $width = round($row["total"] / $total_eoi * 100);
    echo "<div class=\"bar-row\">";
    echo "<p class=\"bar-label\">" . $row["job_ref"] . "</p>";
    echo "<div class=\"bar-track\"><div class=\"bar-fill\" style=\"width: $width%;\"></div></div>";
    echo "<p class=\"bar-value\">" . $row["total"] . "</p>";
    echo "</div>";
}
?>
            </div>
            <div class="dash-panel">
                <h2>Applications by status</h2>
<?php
// Status totals (Asad): count how many EOIs are New, Current and Final
$status_counts = array("New" => 0, "Current" => 0, "Final" => 0);
$status_result = mysqli_query($conn, "SELECT status, COUNT(*) AS total FROM eoi GROUP BY status");
while ($row = mysqli_fetch_assoc($status_result)) {
    $status_counts[$row["status"]] = $row["total"];
}
echo "<div class=\"status-cards\">";
echo "<div class=\"status-card status-new\"><p class=\"dash-number\">" . $status_counts["New"] . "</p><p>New</p></div>";
echo "<div class=\"status-card status-current\"><p class=\"dash-number\">" . $status_counts["Current"] . "</p><p>Current</p></div>";
echo "<div class=\"status-card status-final\"><p class=\"dash-number\">" . $status_counts["Final"] . "</p><p>Final</p></div>";
echo "</div>";
?>
            </div>
        </section>

        <!-- Forms for listing, updating and deleting EOIs -->
        <section class="container manage-forms">
            <form class="manage-form" action="manage.php" method="get">
                <h2>List all EOIs</h2>
                <input type="hidden" name="list" value="all">
                <p>
                    <label for="sort-all">Sort by</label>
                    <select id="sort-all" name="sort">
                        <option value="EOInumber"<?php if ($list == "all" && $sort == "EOInumber") { echo " selected"; } ?>>EOI number</option>
                        <option value="job_ref"<?php if ($list == "all" && $sort == "job_ref") { echo " selected"; } ?>>Job reference</option>
                        <option value="first_name"<?php if ($list == "all" && $sort == "first_name") { echo " selected"; } ?>>First name</option>
                        <option value="last_name"<?php if ($list == "all" && $sort == "last_name") { echo " selected"; } ?>>Last name</option>
                        <option value="status"<?php if ($list == "all" && $sort == "status") { echo " selected"; } ?>>Status</option>
                    </select>
                </p>
                <p><input class="button" type="submit" value="List all"></p>
            </form>

            <form class="manage-form" action="manage.php" method="get">
                <h2>List by job reference</h2>
                <input type="hidden" name="list" value="jobref">
                <p>
                    <label for="list-jobref">Job reference</label>
                    <input type="text" id="list-jobref" name="jobref">
                </p>
                <p>
                    <label for="sort-job">Sort by</label>
                    <select id="sort-job" name="sort">
                        <option value="EOInumber"<?php if ($list == "jobref" && $sort == "EOInumber") { echo " selected"; } ?>>EOI number</option>
                        <option value="first_name"<?php if ($list == "jobref" && $sort == "first_name") { echo " selected"; } ?>>First name</option>
                        <option value="last_name"<?php if ($list == "jobref" && $sort == "last_name") { echo " selected"; } ?>>Last name</option>
                        <option value="status"<?php if ($list == "jobref" && $sort == "status") { echo " selected"; } ?>>Status</option>
                    </select>
                </p>
                <p><input class="button" type="submit" value="List"></p>
            </form>

            <form class="manage-form" action="manage.php" method="get">
                <h2>List by applicant name</h2>
                <input type="hidden" name="list" value="name">
                <p>
                    <label for="list-first">First name</label>
                    <input type="text" id="list-first" name="firstname">
                </p>
                <p>
                    <label for="list-last">Last name</label>
                    <input type="text" id="list-last" name="lastname">
                </p>
                <p>
                    <label for="sort-name">Sort by</label>
                    <select id="sort-name" name="sort">
                        <option value="EOInumber"<?php if ($list == "name" && $sort == "EOInumber") { echo " selected"; } ?>>EOI number</option>
                        <option value="job_ref"<?php if ($list == "name" && $sort == "job_ref") { echo " selected"; } ?>>Job reference</option>
                        <option value="status"<?php if ($list == "name" && $sort == "status") { echo " selected"; } ?>>Status</option>
                    </select>
                </p>
                <p><input class="button" type="submit" value="List"></p>
            </form>

            <form class="manage-form" action="manage.php" method="post">
                <h2>Change an EOI status</h2>
                <p>
                    <label for="eoi-number">EOI number</label>
                    <input type="text" id="eoi-number" name="eoi_number">
                </p>
                <p>
                    <label for="new-status">New status</label>
                    <select id="new-status" name="status">
                        <option value="New">New</option>
                        <option value="Current">Current</option>
                        <option value="Final">Final</option>
                    </select>
                </p>
                <p><input class="button" type="submit" name="change_status" value="Change status"></p>
            </form>

            <form class="manage-form" action="manage.php" method="post">
                <h2>Delete EOIs by job reference</h2>
                <p>
                    <label for="delete-jobref">Job reference</label>
                    <input type="text" id="delete-jobref" name="jobref">
                </p>
                <p><input class="button button-danger" type="submit" name="delete" value="Delete EOIs"></p>
            </form>
        </section>

        <!-- Results table for the selected list -->
        <section class="container manage-results">
<?php
// Run the query and show each EOI as a table row
if ($sql != "") {
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo "<h2>Results</h2>";
        echo "<div class=\"table-wrapper\">";
        echo "<table class=\"eoi-table\">";
        echo "<tr><th>EOI</th><th>Job</th><th>Name</th><th>Date of birth</th><th>Gender</th><th>Address</th><th>Email</th><th>Phone</th><th>Skills</th><th>Other skills</th><th>Status</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            $skills = "";
            if ($row["skill_communication"] == 1) {
                $skills .= "Communication ";
            }
            if ($row["skill_teamwork"] == 1) {
                $skills .= "Teamwork ";
            }
            if ($row["skill_problem_solving"] == 1) {
                $skills .= "Problem solving ";
            }
            if ($row["skill_digital"] == 1) {
                $skills .= "Digital literacy";
            }
            echo "<tr>";
            echo "<td>" . $row["EOInumber"] . "</td>";
            echo "<td>" . $row["job_ref"] . "</td>";
            echo "<td>" . $row["first_name"] . " " . $row["last_name"] . "</td>";
            echo "<td>" . $row["dob"] . "</td>";
            echo "<td>" . $row["gender"] . "</td>";
            echo "<td>" . $row["street_address"] . ", " . $row["suburb"] . " " . $row["state"] . " " . $row["postcode"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["phone"] . "</td>";
            echo "<td>" . $skills . "</td>";
            echo "<td>" . $row["other_skills"] . "</td>";
            echo "<td><span class=\"status-badge status-" . strtolower($row["status"]) . "\">" . $row["status"] . "</span></td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    } else {
        echo "<p>No EOIs found.</p>";
    }
}
mysqli_close($conn);
?>
        </section>
    </main>
<?php include "footer.inc"; ?>
