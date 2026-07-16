<footer class="footer">

    <div class="container">

        <hr class="mb-5">

        <div class="row">

            <!-- Left -->

            <div class="col-lg-7 mb-4 mb-lg-0">

                <div class="d-flex align-items-center mb-3">

                    <img src="assets/images/aca_icon_transparent.png"
                         alt="AcaConnect"
                         height="52"
                         class="me-3">

                    <div>

                        <h5 class="mb-1"><?= SITE_NAME ?></h5>

                        <p class="mb-0">

                            School Management Platform

                        </p>

                    </div>

                </div>

                <p class="footer-description">

                    AcaConnect provides a secure platform that connects
                    school administrators, teachers and parents through
                    attendance, academic reports, communication and mobile
                    applications.

                </p>

            </div>

            <!-- Right -->

            <div class="col-lg-5">

                <h6 class="mb-3">

                    Quick Links

                </h6>

                <div class="footer-links">

                    <a href="privacy-policy.php">
                        Privacy Policy
                    </a>

                    <a href="terms-and-conditions.php">
                        Terms & Conditions
                    </a>

                    <a href="support.php">
                        Support
                    </a>

                </div>

            </div>

        </div>

        <hr class="my-4">

        <div class="row align-items-center">

            <div class="col-md-6">

                © <?= COPYRIGHT_YEAR ?> <?= SITE_NAME ?>.
                All rights reserved.

            </div>

            <div class="col-md-6 text-md-end">

                Trusted by schools across Mauritius

            </div>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


<script>
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {

        link.addEventListener('click', () => {

            const menu = document.querySelector('.navbar-collapse');

            if (menu.classList.contains('show')) {

                new bootstrap.Collapse(menu).hide();

            }

        });

    });
</script>

</body>
</html>