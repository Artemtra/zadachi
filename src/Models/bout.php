<?php
$pageTitle = "О нас";
include 'header.php';
?>

    <h1>О нашей компании</h1>

    <div class="about-content">
        <?php
        $companyInfo = [
            'name' => 'ТехноСервис',
            'year' => 2024,
            'specialization' => 'Веб-разработка'
        ];
        ?>

        <p>Компания <strong><?php echo $companyInfo['name']; ?></strong> работает на рынке с <?php echo $companyInfo['year']; ?> года.</p>
        <p>Мы специализируемся на <?php echo $companyInfo['specialization']; ?> и создании современных веб-решений.</p>
    </div>

    <div class="team">
        <h2>Наша команда</h2>
        <?php
        $teamMembers = [
            ['name' => 'Иван Иванов', 'position' => 'Разработчик'],
            ['name' => 'Мария Петрова', 'position' => 'Дизайнер'],
            ['name' => 'Алексей Сидоров', 'position' => 'Менеджер']
        ];

        foreach ($teamMembers as $member) {
            echo "<div class='team-member'>";
            echo "<h3>{$member['name']}</h3>";
            echo "<p>{$member['position']}</p>";
            echo "</div>";
        }
        ?>
    </div>

<?php include 'footer.php'; ?>