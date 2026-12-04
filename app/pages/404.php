<?php
$page = 'index';   // the old site gave unknown pages the home page's body id
$path = '';        // noindex, canonical to the home page
$title = 'Page Not Found | Ibes Car Rental';
$description = 'The page you requested was not found. Browse active routes at Ibes Car Rental.';
$styles = ['not-found'];
include __DIR__ . '/../partials/header.php';
?>
<section class="page section">
    <div class="container narrow">
        <h1>Page Not Found</h1>
        <p>The page you requested does not exist.</p>
        <a class="btn btn-primary" href="/">Go Home</a>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
