<?php
$pageTitle = "Explore Showcase | AcaConnect";
require 'includes/header.php';

/*
  |--------------------------------------------------------------------------
  | Screenshots
  |--------------------------------------------------------------------------
 */

$screenshots = [
    [
        "portal" => "Administrator Portal",
        "title" => "School Dashboard",
        "image" => "admin_dashboard.png",
        "description" =>
        "Monitor attendance, student statistics, school performance and important indicators from one modern and customizable dashboard."
    ],
    [
        "portal" => "Administrator Portal",
        "title" => "Student Management",
        "image" => "admin_manage_students.png",
        "description" =>
        "Maintain comprehensive student dossiers including personal information, academic history, attendance and parent details."
    ],
    [   
        "portal" => "Administrator Portal",
        "title" => "Attendance Management",
        "image" => "admin_attedance.png",
        "description" =>
        "Monitor student attendance with real-time statistics, automated absence and lateness notifications, attendance trends, and detailed reports."
    ],
    [   
        "portal" => "Administrator Portal",
        "title" => "Add On Modules",
        "image" => "admin_addon_modules.png",
        "description" =>
        "Expand the capabilities of your school management system with optional modules including Library, Payroll, Timetable, Discipline, Student Dossiers, Correspondence, Messaging and many more."
    ],
    [
        "portal" => "Teacher Portal",
        "title" => "Attendance Management",
        "image" => "teacher_attendance.png",
        "description" =>
        "Record attendance quickly while monitoring absences, lateness and attendance trends for every class."
    ],
    [
        "portal" => "Teacher Portal",
        "title" => "Marks Entry",
        "image" => "teacher_markings.png",
        "description" =>
        "Capture exam marks and remarks efficiently and generate accurate academic reports."
    ],
    [
        "portal" => "Teacher Portal",
        "title" => "Form Master",
        "image" => "teacher_formmaster.png",
        "description" =>
        "Monitor attendance, behaviour, academic performance, and class statistics—all from one intuitive dashboard."
    ],
    [
        "portal" => "Parent App",
        "title" => "Parent Mobile App",
        "image" => "parent_portal.png",
        "description" =>
        "Parents receive attendance updates, results, notices and important school communication directly on their mobile devices through SMS, Correspondences or Push Notifications."
    ],
   
    [
        "portal" => "Reports",
        "title" => "Academic Reports",
        "image" => "teacher_reportsheet2.png",
        "description" =>
        "Generate professional report sheets, academic statistics and performance analysis."
    ]
];
?>

<section class="page-header">

    <div class="container">

        <h1>Explore AcaConnect</h1>

        <p class="hero-text">

            Discover the powerful tools that help schools manage
            attendance, academics, communication and administration.

        </p>

    </div>

</section>

<section class="showcase py-5">

    <div class="container">

        

        <?php
        foreach ($screenshots as $index => $shot) {

            $reverse = ($index % 2 == 1);
            ?>

            <div class="row align-items-center showcase-row py-5">

                <?php if (!$reverse) { ?>

                    <!-- IMAGE LEFT -->

                    <div class="col-lg-7 mb-4 mb-lg-0">

                        <img
                            src="assets/images/screenshots/<?= htmlspecialchars(htmlspecialchars($shot['image'])) ?>"
                            loading="lazy"
                            class="img-fluid rounded-4 shadow-lg screenshot-image">

                    </div>

                    <div class="col-lg-5">

                        <span class="portal-badge">

                            <?= htmlspecialchars($shot['portal']) ?>

                        </span>

                        <h2 class="mt-3">

                            <?= htmlspecialchars($shot['title']) ?>

                        </h2>

                        <p class="lead">

                            <?= htmlspecialchars($shot['description']) ?>

                        </p>

                    </div>

                <?php } else { ?>

                    <!-- IMAGE RIGHT -->

                    <div class="col-lg-5 order-lg-1 order-2">

                        <span class="portal-badge">

                            <?= htmlspecialchars($shot['portal']) ?>

                        </span>

                        <h2 class="mt-3">

                            <?= htmlspecialchars($shot['title']) ?>

                        </h2>

                        <p class="lead">

                            <?= htmlspecialchars($shot['description']) ?>

                        </p>

                    </div>

                    <div class="col-lg-7 order-lg-2 order-1 mb-4 mb-lg-0">

                        <img
                            src="assets/images/screenshots/<?= htmlspecialchars($shot['image']) ?>"
                            loading="lazy"
                            class="img-fluid rounded-4 shadow-lg screenshot-image">

                    </div>

                <?php } ?>

            </div>

            <div class="showcase-divider"></div>

        <?php } ?>

    </div>

</section>


<section class="download">

    <div class="container text-center">

        <h2>Ready to Experience AcaConnect?</h2>

        <p class="mb-4">

            Discover how AcaConnect can simplify school administration
            and strengthen communication between schools, teachers and parents.

        </p>

        <a href="<?= APPSTORE_URL ?>"
           class="btn btn-primary btn-lg me-3">

            <i class="bi bi-apple"></i>

            App Store

        </a>

        <a href="<?= PLAYSTORE_URL ?>"
           class="btn btn-dark btn-lg">

            <i class="bi bi-google-play"></i>

            Google Play

        </a>

    </div>

</section>

<?php require 'includes/footer.php'; ?>