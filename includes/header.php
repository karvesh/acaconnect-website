<?php
require_once(__DIR__ . '/config.php');

$pageTitle = $pageTitle ?? SITE_NAME;
?>
<!doctype html>

<html lang="en">

    <head>

        <meta charset="UTF-8">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1">

        <title><?= htmlspecialchars($pageTitle) ?></title>

        <meta
            name="description"
            content="AcaConnect connects schools, teachers and parents through one secure platform.">

        <link rel="icon"
              href="assets/images/favicon.ico">

        <link rel="preconnect"
              href="https://fonts.googleapis.com">

        <link rel="preconnect"
              href="https://fonts.gstatic.com"
              crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
              rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
              rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
              rel="stylesheet">

        <link href="assets/css/style.css"
              rel="stylesheet">

    </head>

    <body>

        <?php include('navbar.php'); ?>