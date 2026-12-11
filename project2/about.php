<?php
// About page (Asad). Member cards and fun facts are loaded from the about table
require_once "settings.php";
$conn = mysqli_connect($host, $user, $pwd, $sql_db);
$result = mysqli_query($conn, "SELECT * FROM about");

$title = "About Our Team | Bayloom";
$page = "about";
include "header.inc";
?>
    <main id="main-content">
        <!-- Page heading -->
        <section class="hero">
            <div class="container">
                <p class="page-label">The people behind the project</p>
                <h1>Different minds.<br>Learning together.</h1>
                <p class="hero-description">Meet Hassan, Rayyan, Zayan, Asad and Joud: five students working together to create a Bayloom EdTech recruitment website.</p>
            </div>
        </section>

        <!-- Group details: group name, class day and project -->
        <section class="container group-section">
            <div>
                <p class="page-label">Our student team</p>
                <h2>A small team.<br>A shared ambition.</h2>
                <p>We are Group 4, building a recruitment website for an educational technology company. In Part 2 we turned our static pages into a dynamic website using PHP and MySQL.</p>
            </div>
            <div class="group-details">
                <ul>
                    <li>
                        <strong>G04 — Educational Technology Company</strong>
                        <ul>
                            <li>Unit: COS10026 Web Technology Project</li>
                            <li>Class day: Tuesday lab, 10:00am to 12:00pm (Room C0-03)</li>
                            <li>Lectures: Sunday 9:00am and Tuesday 1:00pm with Hamada</li>
                            <li>Project: Applied Web Project, Part 1 and Part 2</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Member cards built from the about table -->
        <section class="container members-section">
            <p class="page-label">Meet the team</p>
            <h2>Our members</h2>
            <div class="member-grid">
<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<article class=\"member\">";
    echo "<h3>" . $row["full_name"] . "</h3>";
    echo "<p class=\"member-role\">" . $row["page_role"] . "</p>";
    echo "<p class=\"student-id\">Student ID: " . $row["student_id"] . "</p>";
    echo "<dl>";
    echo "<dt>Part 1 contribution</dt><dd>" . $row["part1_work"] . "</dd>";
    echo "<dt>Part 2 contribution</dt><dd>" . $row["part2_work"] . "</dd>";
    echo "<dt>Quote</dt><dd dir=\"rtl\">" . $row["quote"] . "</dd>";
    echo "<dt>English translation</dt><dd>" . $row["translation"] . "</dd>";
    echo "</dl>";
    echo "</article>";
}
?>
            </div>
        </section>

        <!-- Group photo -->
        <section class="container photo-section">
            <p class="page-label">Together as a team</p>
            <h2>Meet our team</h2>
            <figure class="group-photo">
                <img src="images/group-photo.jpg" alt="Group photo of the five Group 4 members, Hassan, Rayyan, Zayan, Asad and Joud, standing together">
                <figcaption>Group 4: Hassan, Rayyan, Zayan, Asad and Joud</figcaption>
            </figure>
        </section>

        <!-- Fun facts table (Joud) loaded from the about table -->
        <section class="container facts-section">
            <h2>A little more about us</h2>
            <div class="table-wrapper">
                <table>
                    <caption>Our team's dream jobs, coding snacks and hometowns</caption>
                    <thead>
                        <tr>
                            <th scope="col">Member</th>
                            <th scope="col">Dream job</th>
                            <th scope="col">Coding snack</th>
                            <th scope="col">Hometown</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
$result = mysqli_query($conn, "SELECT * FROM about");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<th scope=\"row\">" . $row["full_name"] . "</th>";
    echo "<td>" . $row["dream_job"] . "</td>";
    echo "<td>" . $row["snack"] . "</td>";
    echo "<td>" . $row["hometown"] . "</td>";
    echo "</tr>";
}
mysqli_close($conn);
?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Inclusion statement -->
        <section class="inclusion-section">
            <div class="container">
                <p class="page-label">Learning belongs to everyone</p>
                <h2>Different perspectives.<br>A better future.</h2>
                <p>Bayloom welcomes applications from Aboriginal and Torres Strait Islander peoples. We value the knowledge and perspectives that diverse teams bring to digital learning.</p>
                <p>Our recruitment website supports inclusion through clearly labelled forms, readable content and navigation that can be used with a keyboard.</p>
            </div>
        </section>
    </main>
<?php include "footer.inc"; ?>
