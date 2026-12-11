<?php
// Application form (Zayan). All checking is done on the server in process_eoi.php
$title = "Apply for a role | Bayloom";
$page = "apply";
include "header.inc";
?>
    <main id="main-content">
        <section class="page-intro" aria-labelledby="page-title">
            <div class="container">
                <p class="section-label">Join Bayloom</p>
                <h1 id="page-title">Apply for a role</h1>
                <p class="intro-description">Tell us a little about yourself and the role you are interested in. Start by choosing a job reference from our opportunities page.</p>
                <a class="text-link" href="jobs.php">View job descriptions</a> | <a class="text-link" href="track.php">Already applied? Track your application</a>
            </div>
        </section>

        <div class="container apply-content">
            <!-- novalidate turns off browser checks so the server does the validation -->
            <form class="application-form" id="application-form" method="post" action="process_eoi.php" novalidate="novalidate">
                <div class="form-introduction">
                    <h2>Application form</h2>
                    <p class="bold-note">All fields are required unless marked optional.</p>
                </div>

                <fieldset class="form-section">
                    <!-- Section 1: the job reference (filled in automatically when coming from the Jobs page) -->
                    <legend><span>01</span> Your role</legend>
                    <div class="form-grid">
                        <div class="field-wide">
                            <label for="jobref">Job reference number</label>
                            <input id="jobref" name="jobref" type="text" value="<?php if (isset($_GET["jobref"])) { echo htmlspecialchars($_GET["jobref"]); } ?>">
                            <p class="field-help">ED101: Web Developer | ED102: UI/UX Designer. Enter five letters or numbers.</p>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <!-- Section 2: personal details -->
                    <legend><span>02</span> Personal details</legend>
                    <div class="form-grid">
                        <div>
                            <label for="first-name">First name</label>
                            <input id="first-name" name="firstname" type="text">
                        </div>
                        <div>
                            <label for="last-name">Last name</label>
                            <input id="last-name" name="lastname" type="text">
                        </div>
                        <p class="field-help field-wide">Names must use 1 to 20 letters A to Z, without spaces or punctuation.</p>
                        <div>
                            <label for="dob">Date of birth</label>
                            <input id="dob" name="dob" type="text">
                            <p class="field-help">dd/mm/yyyy</p>
                        </div>
                        <fieldset class="choice-group field-wide">
                            <legend>Gender</legend>
                            <div class="choices">
                                <label class="choice" for="gender-female"><input id="gender-female" name="gender" type="radio" value="Female"> Female</label>
                                <label class="choice" for="gender-male"><input id="gender-male" name="gender" type="radio" value="Male"> Male</label>
                            </div>
                        </fieldset>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <!-- Section 3: address and contact details -->
                    <legend><span>03</span> Address and contact</legend>
                    <div class="form-grid">
                        <div class="field-wide">
                            <label for="street">Street address</label>
                            <input id="street" name="streetaddress" type="text">
                            <p class="field-help">Up to 40 characters.</p>
                        </div>
                        <div>
                            <label for="suburb">Suburb / Town</label>
                            <input id="suburb" name="suburb" type="text">
                            <p class="field-help">Up to 40 characters.</p>
                        </div>
                        <div>
                            <label for="state">State / Territory</label>
                            <select id="state" name="state">
                                <option value="">Choose a state</option>
                                <option value="VIC">VIC</option>
                                <option value="NSW">NSW</option>
                                <option value="QLD">QLD</option>
                                <option value="NT">NT</option>
                                <option value="WA">WA</option>
                                <option value="SA">SA</option>
                                <option value="TAS">TAS</option>
                                <option value="ACT">ACT</option>
                            </select>
                        </div>
                        <div>
                            <label for="postcode">Postcode</label>
                            <input id="postcode" name="postcode" type="text">
                            <p class="field-help">Exactly four digits.</p>
                        </div>
                        <div>
                            <label for="phone">Phone number</label>
                            <input id="phone" name="phone" type="text">
                            <p class="field-help">8 to 12 digits, no spaces.</p>
                        </div>
                        <div class="field-wide">
                            <label for="email">Email address</label>
                            <input id="email" name="email" type="text">
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <!-- Section 4: skills (at least one must be ticked) -->
                    <legend><span>04</span> Your skills</legend>
                    <fieldset class="choice-group">
                        <legend>Core skills</legend>
                        <p class="skills-help">Tick at least one skill you can demonstrate.</p>
                        <div class="skills-grid">
                            <label class="choice" for="skill-communication"><input id="skill-communication" type="checkbox" name="skill_communication" value="yes"> Communication</label>
                            <label class="choice" for="skill-teamwork"><input id="skill-teamwork" type="checkbox" name="skill_teamwork" value="yes"> Teamwork</label>
                            <label class="choice" for="skill-problem-solving"><input id="skill-problem-solving" type="checkbox" name="skill_problem_solving" value="yes"> Problem solving</label>
                            <label class="choice" for="skill-digital"><input id="skill-digital" type="checkbox" name="skill_digital" value="yes"> Digital literacy</label>
                        </div>
                    </fieldset>
                    <div class="other-skills">
                        <label for="other-skills">Other skills (optional)</label>
                        <textarea id="other-skills" name="otherskills" rows="4" placeholder="Tell us about any other relevant skills or experience."></textarea>
                    </div>
                </fieldset>

                <div class="form-actions">
                    <button class="button" type="submit">Submit application</button>
                    <button class="button button-secondary" type="reset">Clear form</button>
                </div>
            </form>
        </div>
    </main>
<?php include "footer.inc"; ?>
