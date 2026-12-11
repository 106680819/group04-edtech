        <!-- Main menu. PHP adds the class current to the link of the page we are on -->
        <nav aria-label="Main navigation">
            <a <?php if ($page == "home") { echo 'class="current" aria-current="page"'; } ?> href="index.php">Home</a>
            <a <?php if ($page == "jobs") { echo 'class="current" aria-current="page"'; } ?> href="jobs.php">Jobs</a>
            <a <?php if ($page == "apply") { echo 'class="current" aria-current="page"'; } ?> href="apply.php">Apply</a>
            <a <?php if ($page == "about") { echo 'class="current" aria-current="page"'; } ?> href="about.php">About</a>
            <a <?php if ($page == "impact") { echo 'class="current" aria-current="page"'; } ?> href="impact.php">Our Impact</a>
        </nav>
