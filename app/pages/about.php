<?php
$page = 'about';
$path = '/about';
$title = 'About Ibes Car Rental | Local Antigua Rental and Taxi Team';
$description = 'Learn about Ibes Car Rental, our service standards, and why travelers trust our local team across Antigua.';
$styles = ['about'];
include __DIR__ . '/../partials/header.php';
?>
<section class="general-header">
    <h1>About Ibes Car Rental</h1>
</section>

<section id="about-section">
    <div class="inner">
        <div class="about-panel">
            <img src="<?= e(asset('img/misc/optimized/Freepik-whiteSUV-Palms-SandyBeach-Couple-09-1800.jpg')) ?>" alt="Couple standing by a parked car on the beach">
            <div>
                <h2>WELCOME TO IBES CAR RENTAL</h2>
                <p>Ibes Car Rental has been servicing the transport industry in Antigua for years and we are dedicated to growing our company as the tourism sector and economy of Antigua &amp; Barbuda expands.</p>
                <p>Whether you’re a new visitor to our islands or a national returning for a family gathering, we welcome all. Ibes Car Rental is here to provide quality transportation services customized to your specific needs.</p>
                <em>— Irwin Philo, Owner of Ibes Car Rental</em>
            </div>
        </div>

        <div class="about-panel">
            <img src="<?= e(asset('img/misc/optimized/Harbour-NelsonsDockyard-Air-JMR18809-1800.jpg')) ?>" alt="Aerial view of English Harbour">
            <div>
                <h2>WELCOME TO ANTIGUA</h2>
                <p>Antigua has so much to offer our visitors. We at Ibes Car Rental want to make your visit one of discovery and exploration. Please don’t hesitate to ask us for guidance – we will do our best to point you in the right direction.</p>
                <ul>
                    <li>365 beaches to explore</li>
                    <li>World Renowned Nelson’s Dockyard National Park</li>
                    <li>Fig Tree Drive &amp; The Rainforest</li>
                    <li>Nightlife &amp; Entertainment</li>
                    <li>So much more...</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
