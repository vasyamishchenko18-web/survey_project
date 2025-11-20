<?php
// Встановлюємо часовий пояс
date_default_timezone_set('Europe/Kiev');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Отримуємо дані з форми
    $name = $_POST['name'];
    $email = $_POST['email'];
    $q1 = $_POST['q1'];
    $q2 = $_POST['q2'];
    $q3 = $_POST['q3'];
    $q4 = $_POST['q4'];

    // Формуємо ім’я файлу за датою та часом
    $datetime = date('Y-m-d_H-i-s');
    $filename = "survey/survey_$datetime.txt";

    // Вміст файлу
    $content = "Дата та час: " . date('Y-m-d H:i:s') . "\n";
    $content .= "Ім'я: $name\n";
    $content .= "Email: $email\n";
    $content .= "1. Улюблений фронтенд-фреймворк: $q1\n";
    $content .= "2. Улюблена мова програмування: $q2\n";
    $content .= "3. Години програмування на тиждень: $q3\n";
    $content .= "4. Технології для вивчення: $q4\n";

    // Запис у файл
    file_put_contents($filename, $content);

    // ✅ Виводимо повідомлення з датою та часом
    echo "<h2>Дякуємо за заповнення анкети!</h2>";
    echo "<p>Дата та час заповнення форми: <strong>" . date('Y-m-d H:i:s') . "</strong></p>";
    echo "<p><a href='index.php'>Повернутися до форми</a></p>";
}
?>
