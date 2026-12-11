<?php
// Our Impact page (Joud). Uses the shared header, menu and footer
$title = "Our Impact | Bayloom";
$page = "impact";
include "header.inc";
?>
    <main id="main-content">
        <!-- Page heading with a background graphic -->
        <section class="impact-hero">
            <div class="impact-container">
                <p class="impact-eyebrow">OUR IMPACT</p>
                <h1>Learning should open doors.</h1>
                <p class="impact-intro">At Bayloom, we believe every learner deserves access to meaningful educational opportunities and the support to build a brighter future.</p>
                <a href="#our-priorities" class="impact-button">Explore our impact</a>
            </div>
        </section>

        <!-- Our priorities -->
        <section id="our-priorities" class="impact-section">
            <div class="impact-container">
                <h2>What matters to us</h2>
                <p class="impact-section-intro">We focus on creating opportunities, supporting inclusion, and connecting people with learning.</p>
                <div class="impact-grid">
                    <article class="impact-card">
                        <span class="impact-number">01</span>
                        <h3>Access to learning</h3>
                        <p>We aim to make learning opportunities easier to discover and access.</p>
                    </article>
                    <article class="impact-card">
                        <span class="impact-number">02</span>
                        <h3>Inclusive opportunities</h3>
                        <p>We value different backgrounds, experiences, abilities, and perspectives.</p>
                    </article>
                    <article class="impact-card">
                        <span class="impact-number">03</span>
                        <h3>Meaningful connections</h3>
                        <p>We help connect learners, educators, and opportunities that support growth.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Focus areas -->
        <section class="impact-section impact-section-alt">
            <div class="impact-container">
                <h2>Our focus areas</h2>
                <p class="impact-section-intro">Our work is guided by these priorities.</p>
                <div class="impact-table-wrapper">
                    <table class="impact-table">
                        <caption>Bayloom's educational impact priorities</caption>
                        <thead>
                            <tr>
                                <th scope="col">Focus area</th>
                                <th scope="col">Our commitment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Accessibility</th>
                                <td>Present information clearly and make opportunities easier to find.</td>
                            </tr>
                            <tr>
                                <th scope="row">Inclusion</th>
                                <td>Respect different needs and perspectives.</td>
                            </tr>
                            <tr>
                                <th scope="row">Opportunity</th>
                                <td>Help people discover relevant learning and career pathways.</td>
                            </tr>
                            <tr>
                                <th scope="row">Community</th>
                                <td>Encourage positive connections and collaboration.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="impact-section">
            <div class="impact-container impact-feature">
                <div>
                    <p class="impact-eyebrow">OUR APPROACH</p>
                    <h2>Learning for everyone</h2>
                </div>
                <div>
                    <p>Education can create new possibilities when people feel welcomed, supported, and able to participate. Bayloom aims to present opportunities in a clear, approachable, and inclusive way.</p>
                    <p class="impact-note">Everyone should have the chance to explore opportunities and take their next step.</p>
                </div>
            </div>
        </section>

        <section class="impact-section impact-section-alt">
            <div class="impact-container">
                <h2>Inclusion and belonging</h2>
                <p>Bayloom welcomes applications from Aboriginal and Torres Strait Islander peoples. We value diverse experiences and perspectives and aim to support an accessible and inclusive recruitment process. We aim to make information clear and provide an environment where people feel respected and welcomed.</p>
            </div>
        </section>

        <section class="impact-section">
            <div class="impact-container">
                <h2>How we create impact</h2>
                <div class="impact-steps">
                    <article class="impact-step">
                        <h3>Discover</h3>
                        <p>Explore learning and career opportunities.</p>
                    </article>
                    <article class="impact-step">
                        <h3>Connect</h3>
                        <p>Find information that supports your goals.</p>
                    </article>
                    <article class="impact-step">
                        <h3>Grow</h3>
                        <p>Take the next step in your learning journey.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="impact-section impact-section-alt">
            <div class="impact-container">
                <h2>Be part of the change</h2>
                <p>Help us create more accessible and inclusive learning opportunities.</p>
                <a href="jobs.php" class="impact-button">Explore career opportunities</a>
            </div>
        </section>
    </main>
<?php include "footer.inc"; ?>
