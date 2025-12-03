<?php
$pageTitle = "Главная страница";
include 'header.php';
?>

    <h1>Добро пожаловать на наш сайт!</h1>

    <div class="welcome-section">
        <?php
        // Простой пример PHP
        $currentTime = date('H:i:s');
        $greeting = "Текущее время: $currentTime";
        echo "<p class='time'>$greeting</p>";
        ?>

        <p>Это главная страница нашего сайта, созданного на PHP и HTML.</p>
    </div>

    <div class="features">
        <h2>Наши преимущества:</h2>
        <ul>
            <?php
            $features = [
                "Качественные услуги",
                "Профессиональная команда",
                "Быстрая поддержка",
                "Доступные цены"
            ];

            foreach ($features as $feature) {
                echo "<li>$feature</li>";
            }
            ?>
        </ul>
    </div>

<?php include 'footer.php'; ?>