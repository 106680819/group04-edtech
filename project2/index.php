<?php
// Home page (Hassan). Sets the page title and loads the shared header
$title = "Bayloom | Home";
$page = "home";
include "header.inc";
?>
    <main id="main-content">
        <!-- Hero section with the main heading and team photo -->
        <section class="hero">
            <div class="column-left">
                <p class="label">WELCOME TO BAYLOOM</p>
                <h1>Better tools.<br><span class="gold">Brighter futures.</span></h1>
                <p class="slogan">Learning without barriers.</p>
                <p>We build digital learning tools that make studying and teaching simpler. Join us in making education easier to access, one thoughtful idea at a time.</p>
                <p>
                    <a class="button" href="jobs.php">View open roles<img class="icon" src="images/icon-arrow-white.svg" alt="" width="18" height="18"></a>
                    <a class="text-link" href="#what-we-do">Discover Bayloom</a>
                </p>
            </div>
            <div class="column-right">
                <img class="hero-photo" src="images/learning-team.jpg" alt="Four people laughing and working together around a table with coffee.">
                <p class="caption">Good learning starts with working together.</p>
            </div>
        </section>
        <!-- What we do: the services Bayloom offers -->
        <section id="what-we-do">
            <div class="column-left">
                <p class="label">WHAT WE DO</p>
                <h2>Making room for every learner.</h2>
                <p>Bayloom is an Australian EdTech company. We create learning platforms, classroom tools and clear digital experiences for students and teachers.</p>
                <p>Our approach is simple: listen to the people using our tools, keep things easy to understand, and make space for different ways of learning.</p>
                <p><a class="text-link" href="about.php">Learn more about Bayloom<img class="icon" src="images/icon-arrow-green.svg" alt="" width="18" height="18"></a></p>
            </div>
            <div class="column-right">
                <table>
                    <caption>Our learning tools</caption>
                    <tr>
                        <th colspan="2" class="table-title">Digital tools, designed around people</th>
                    </tr>
                    <tr>
                        <th>What we build</th>
                        <th>Who it supports</th>
                    </tr>
                    <tr>
                        <td class="service"><img class="service-icon" src="images/icon-platform.svg" alt="" width="22" height="22">Learning platforms</td>
                        <td>Students accessing lessons and resources online.</td>
                    </tr>
                    <tr>
                        <td class="service"><img class="service-icon" src="images/icon-dashboard.svg" alt="" width="22" height="22">Teacher dashboards</td>
                        <td>Teachers planning lessons and organising class materials.</td>
                    </tr>
                    <tr>
                        <td class="service"><img class="service-icon" src="images/icon-access.svg" alt="" width="22" height="22">Accessible interfaces</td>
                        <td>Learners with different needs, abilities and devices.</td>
                    </tr>
                </table>
            </div>
        </section>
        <!-- Careers section with a search form that sends the search word to search.php -->
        <section class="careers">
            <div class="column-left">
                <p class="label">GROW WITH US</p>
                <h2>Your next chapter could start here.</h2>
                <p>Interested in design, development or education? Bring your ideas to a team that cares about how people learn.</p>
                <p><a class="text-link" href="jobs.php">Explore our opportunities<img class="icon" src="images/icon-arrow-green.svg" alt="" width="18" height="18"></a></p>
            </div>
            <div class="column-right">
                <div class="search-box">
                    <h3>Find your place at Bayloom</h3>
                    <form action="search.php" method="get">
                        <p><label for="job-search"><img class="label-icon" src="images/icon-search.svg" alt="" width="18" height="18">Search opportunities</label></p>
                        <p>
                            <input type="search" id="job-search" name="q" placeholder="e.g. Web Developer">
                            <input type="submit" value="Search jobs">
                        </p>
                    </form>
                    <p class="small">Search by job title or reference.</p>
                    <p class="note">We welcome different perspectives, including those of Aboriginal and Torres Strait Islander peoples, and aim to make our recruitment process accessible to everyone.</p>
                </div>
            </div>
        </section>
    </main>
<!-- Shared footer -->
<?php include "footer.inc"; ?>
