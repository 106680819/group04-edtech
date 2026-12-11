<?php
// Jobs page (Rayyan). Every job card is loaded from the jobs table
require_once "settings.php";
$conn = mysqli_connect($host, $user, $pwd, $sql_db);
// Get all jobs and count how many there are
$result = mysqli_query($conn, "SELECT * FROM jobs");
$total_jobs = mysqli_num_rows($result);

$title = "Jobs | Bayloom";
$page = "jobs";
include "header.inc";
?>
    <main id="main-content">
        <!-- Page intro with the job search form (GET, sends to search.php) -->
        <section class="page-intro" aria-labelledby="page-title">
            <div class="container">
                <p class="section-label">Careers at Bayloom</p>
                <h1 id="page-title">Build a career.<br>Make a <span>difference.</span></h1>
                <p class="intro-description">Help us create digital tools that make learning easier. Explore our current opportunities in web development and design.</p>
                <form class="job-search" action="search.php" method="get">
                    <label for="q">Search jobs</label>
                    <input type="search" id="q" name="q" placeholder="e.g. Designer or ED101">
                    <input class="button" type="submit" value="Search">
                </form>
            </div>
        </section>

        <div class="container jobs-content">
            <!-- Side box explaining how to apply -->
            <aside class="jobs-aside" aria-labelledby="aside-title">
                <p class="section-label">Your next step</p>
                <h2 id="aside-title">How to apply</h2>
                <ol>
                    <li>Read the role and check its essential requirements.</li>
                    <li>Note the five-character job reference.</li>
                    <li>Complete the application form using that reference.</li>
                </ol>
                <a class="text-link" href="apply.php">Go to the application form &rarr;</a>
                <hr>
                <h3>A place for different perspectives</h3>
                <p>We welcome applicants from different backgrounds, including Aboriginal and Torres Strait Islander peoples. We value the experiences and ideas that each person brings.</p>
            </aside>

            <!-- List of jobs built from the database -->
            <div class="job-list">
                <p class="job-count"><?php echo $total_jobs; ?> open positions right now</p>
<?php
// Build one job card for each row in the jobs table
while ($row = mysqli_fetch_assoc($result)) {
echo "<section class=\"job-card\" id=\"" . $row["job_ref"] . "\">";
echo "<p class=\"section-label\">" . $row["category"] . " &middot; " . $row["job_ref"] . "</p>";
echo "<h2>" . $row["title"] . "</h2>";
echo "<p>" . $row["summary"] . "</p>";
// Count how many applications this job has in the eoi table
$ref = $row["job_ref"];
$count_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM eoi WHERE job_ref = '$ref'");
$count_row = mysqli_fetch_assoc($count_result);
echo "<p class=\"applicant-count\">" . $count_row["total"] . " people have applied so far</p>";
echo "<dl class=\"job-meta\">";
echo "<div><dt>Reference</dt><dd>" . $row["job_ref"] . "</dd></div>";
echo "<div><dt>Employment</dt><dd>" . $row["employment"] . "</dd></div>";
echo "<div><dt>Annual salary</dt><dd>" . $row["salary"] . "</dd></div>";
echo "<div><dt>Reports to</dt><dd>" . $row["reports_to"] . "</dd></div>";
echo "</dl>";
echo "<h3>What you will do</h3>";
echo "<ul>" . $row["duties"] . "</ul>";
echo "<h3>Essential requirements</h3>";
echo "<ul>" . $row["essential"] . "</ul>";
echo "<h3>Preferable skills</h3>";
echo "<ul>" . $row["preferable"] . "</ul>";
// Apply link sends the job reference in the address so the form fills it in
echo "<div class=\"job-apply\">";
echo "<a class=\"button\" href=\"apply.php?jobref=" . $row["job_ref"] . "\">Apply for " . $row["title"] . "</a>";
echo "<p>The reference <strong>" . $row["job_ref"] . "</strong> will be filled in for you.</p>";
echo "</div>";
echo "</section>";
}
mysqli_close($conn);
?>
            </div>
        </div>
    </main>
<?php include "footer.inc"; ?>
