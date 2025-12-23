<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Housekeeping Services</title>
    <link rel="stylesheet" href="product_page.css">
</head>
<body>
    <header>
        <h1>Our Housekeeping Services</h1>
        <nav>
            <ul>
                <li><a href="#home-cleaning">Home Cleaning</a></li>
                <li><a href="#bathroom-cleaning">Bathroom Cleaning</a></li>
                <li><a href="#curtain-cleaning">Curtain Cleaning</a></li>
                <li><a href="#deep-cleaning">Deep Cleaning</a></li>
                <li><a href="#disinfectant-cleaning">Disinfectant Cleaning</a></li>
                <li><a href="#lawn-maintenance">Lawn Maintenance</a></li>
            </ul>
        </nav>
    </header>

    <section id="services">
        <?php
        $services = [
            [
                'id' => 'home-cleaning',
                'name' => 'Home Cleaning',
                'description' => 'Comprehensive cleaning service for your entire home, including dusting, vacuuming, and mopping.',
                'price' => '$100',
                'image' => 'images/home-cleaning.jpg',
                'link' => 'service-home-cleaning.php'
            ],
            [
                'id' => 'bathroom-cleaning',
                'name' => 'Bathroom Cleaning',
                'description' => 'Thorough cleaning and sanitizing of all bathroom surfaces, fixtures, and mirrors.',
                'price' => '$50',
                'image' => 'images/bathroom-cleaning.jpg',
                'link' => 'service-bathroom-cleaning.php'
            ],
            [
                'id' => 'curtain-cleaning',
                'name' => 'Curtain Cleaning',
                'description' => 'Careful cleaning of curtains to remove dust, stains, and allergens.',
                'price' => '$75',
                'image' => 'images/curtain-cleaning.jpg',
                'link' => 'service-curtain-cleaning.php'
            ],
            [
                'id' => 'deep-cleaning',
                'name' => 'Deep Cleaning',
                'description' => 'A thorough deep cleaning of every nook and corner, including hidden spots and hard-to-reach areas.',
                'price' => '$150',
                'image' => 'images/deep-cleaning.jpg',
                'link' => 'service-deep-cleaning.php'
            ],
            [
                'id' => 'disinfectant-cleaning',
                'name' => 'Disinfectant Cleaning',
                'description' => 'Complete disinfectant cleaning to sanitize all areas and prevent the spread of germs and bacteria.',
                'price' => '$120',
                'image' => 'images/disinfectant-cleaning.jpg',
                'link' => 'service-disinfectant-cleaning.php'
            ],
            [
                'id' => 'lawn-maintenance',
                'name' => 'Lawn Maintenance',
                'description' => 'Professional lawn mowing, edging, and trimming to keep your yard in perfect shape.',
                'price' => '$80',
                'image' => 'images/lawn-maintenance.jpg',
                'link' => 'service-lawn-maintenance.php'
            ]
        ];

        foreach ($services as $service) {
            echo '<a href="' . $service['link'] . '">';
            echo '<div class="service" id="' . $service['id'] . '">';
            echo '<img src="' . $service['image'] . '" alt="' . $service['name'] . '">';
            echo '<h2>' . $service['name'] . '</h2>';
            echo '<p>' . $service['description'] . '</p>';
            echo '<p class="price">Price: ' . $service['price'] . '</p>';
            echo '</div>';
            echo '</a>';
        }
        ?>
    </section>

    <footer>
        <p>&copy; 2024 CleanHome Services - All Rights Reserved</p>
    </footer>
</body>
</html>