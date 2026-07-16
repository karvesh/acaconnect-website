<?php

$pageTitle = "Support | AcaConnect";
require 'includes/header.php';

?>

<!-- ================= HERO ================= -->

<section class="page-header">

    <div class="container text-center">

        <h1>Support Centre</h1>

    </div>

</section>

<!-- ================= SUPPORT ================= -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2>Frequently Asked Questions</h2>

            <p class="lead">

                Find answers to the most common questions.

            </p>

        </div>

        <div class="accordion" id="supportAccordion">

            <!-- Question 1 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button"

                            type="button"

                            data-bs-toggle="collapse"

                            data-bs-target="#q1">

                        What is AcaConnect?

                    </button>

                </h2>

                <div id="q1"

                     class="accordion-collapse collapse show"

                     data-bs-parent="#supportAccordion">

                    <div class="accordion-body">

                        AcaConnect is a cloud-based School Management Platform
                        that connects school administrators, teachers,
                        parents and students through one secure platform.

                    </div>

                </div>

            </div>

            <!-- Question 2 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"

                            type="button"

                            data-bs-toggle="collapse"

                            data-bs-target="#q2">

                        I forgot my password.

                    </button>

                </h2>

                <div id="q2"

                     class="accordion-collapse collapse"

                     data-bs-parent="#supportAccordion">

                    <div class="accordion-body">

                        Please contact your school's administrator.
                        Passwords are managed by each participating school.

                    </div>

                </div>

            </div>

            <!-- Question 3 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"

                            type="button"

                            data-bs-toggle="collapse"

                            data-bs-target="#q3">

                        I cannot login.

                    </button>

                </h2>

                <div id="q3"

                     class="accordion-collapse collapse"

                     data-bs-parent="#supportAccordion">

                    <div class="accordion-body">

                        Verify your email address, password and Internet
                        connection. If the problem continues,
                        please contact your school administrator.

                    </div>

                </div>

            </div>

            <!-- Question 4 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"

                            type="button"

                            data-bs-toggle="collapse"

                            data-bs-target="#q4">

                        I am not receiving notifications.

                    </button>

                </h2>

                <div id="q4"

                     class="accordion-collapse collapse"

                     data-bs-parent="#supportAccordion">

                    <div class="accordion-body">

                        Ensure notifications are enabled for AcaConnect
                        in your device settings and that your phone
                        has an active Internet connection.

                    </div>

                </div>

            </div>

            <!-- Question 5 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"

                            type="button"

                            data-bs-toggle="collapse"

                            data-bs-target="#q5">

                        My child does not appear in the app.

                    </button>

                </h2>

                <div id="q5"

                     class="accordion-collapse collapse"

                     data-bs-parent="#supportAccordion">

                    <div class="accordion-body">

                        Student information is managed by your school.
                        Please contact your school administrator if your
                        child is missing from your account.

                    </div>

                </div>

            </div>

            <!-- Question 6 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"

                            type="button"

                            data-bs-toggle="collapse"

                            data-bs-target="#q6">

                        Can I use AcaConnect on multiple devices?

                    </button>

                </h2>

                <div id="q6"

                     class="accordion-collapse collapse"

                     data-bs-parent="#supportAccordion">

                    <div class="accordion-body">

                        Yes.
                        You may securely access your account from supported
                        mobile devices and web browsers using your authorised
                        login credentials.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= CONTACT ================= -->

<section class="download">

    <div class="container text-center">

        <h2>Still need help?</h2>

        <p>

            Our support team will be happy to assist you.

        </p>

        <a href="mailto:support@acaconnect.net"

           class="btn btn-primary btn-lg">

            <i class="bi bi-envelope-fill"></i>

            support@acaconnect.net

        </a>

        <div class="mt-4 text-muted">

            Mauritius

        </div>

    </div>

</section>

<?php require 'includes/footer.php'; ?>