<?php
// Get current page filename
$currentPage = basename($_SERVER['PHP_SELF']);

// Map filenames to headings
$headings = [
        'index.php' => 'Home',
        'album.php' => 'Album ',
        'about.php' => 'About',
        'contact.php' => 'Contact',
];

// Set $heading dynamically, default if page not in array
$heading = $headings[$currentPage] ?? 'All about trees ...';
?>

<header class="bg-light py-3 mb-4">
    <div class="container">
        <h1 class="h3 text-dark"><?= $heading ?></h1>
    </div>
</header>
