<?php
// Job search results (Rayyan). Uses GET and a LIKE query
require_once "settings.php";
$conn = mysqli_connect($host, $user, $pwd, $sql_db);
// Keep the search word so it can be shown again in the box (htmlspecialchars stops HTML being injected)
$search = "";
if (isset($_GET["q"])) {
    $search = htmlspecialchars(trim($_GET["q"]));
}

$title = "Search jobs | Bayloom";
$page = "jobs";
include "header.inc";
?>
    <main id="main-content">
        <!-- Search form, showing the word that was searched -->
        <section class="page-intro">
            <div class="container">
                <p class="section-label">Search our jobs</p>
                <h1>Search results</h1>
                <form class="job-search" action="search.php" method="get">
                    <label for="q">Search jobs</label>
                    <input type="search" id="q" name="q" placeholder="e.g. Designer or ED101" value="<?php echo $search; ?>">
                    <input class="button" type="submit" value="Search">
                </form>
            </div>
        </section>
        <div class="container search-results">
<?php
// Only search when the user typed something
if (isset($_GET["q"]) && $_GET["q"] != "") {
// Escape the search word, then match it against the job title or reference
$q = mysqli_real_escape_string($conn, trim($_GET["q"]));
$sql = "SELECT * FROM jobs WHERE title LIKE '%$q%' OR job_ref LIKE '%$q%'";
$result = mysqli_query($conn, $sql);

// Show how many jobs were found, or a message if none matched
$found = mysqli_num_rows($result);
if ($found > 0) {
    echo "<p class=\"job-count\">$found job(s) found for \"$search\"</p>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<section class=\"job-card\">";
        echo "<p class=\"section-label\">" . $row["category"] . " &middot; " . $row["job_ref"] . "</p>";
        echo "<h2>" . $row["title"] . "</h2>";
        echo "<p>" . $row["summary"] . "</p>";
        echo "<p><a class=\"text-link\" href=\"jobs.php#" . $row["job_ref"] . "\">Read the full job description</a> | <a class=\"text-link\" href=\"apply.php?jobref=" . $row["job_ref"] . "\">Apply now</a></p>";
        echo "</section>";
    }
} else {
    echo "<p class=\"job-count\">No jobs found for \"$search\". Try another word, such as Developer or ED102.</p>";
}
} else {
echo "<p>Please enter a job title or reference to search.</p>";
}
mysqli_close($conn);
?>
            <p><a class="text-link" href="jobs.php">Back to all jobs</a></p>
        </div>
    </main>
<?php include "footer.inc"; ?>
