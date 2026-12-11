<!DOCTYPE html>
<!-- Shared header file: page head, skip link, logo and menu. Each page sets $title and $page before including it -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bayloom EdTech recruitment website">
    <meta name="author" content="Group 4">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<!-- The body class (e.g. home-page) lets each page have its own CSS rules -->
<body class="<?php echo $page; ?>-page">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <header>
        <div class="brand">
            <a href="index.php"><img src="images/bayloom-logo.svg" alt="Bayloom home"></a>
            <p>EDUCATIONAL TECHNOLOGY</p>
        </div>
<!-- The main menu is kept in its own file -->
<?php include "nav.inc"; ?>
    </header>
