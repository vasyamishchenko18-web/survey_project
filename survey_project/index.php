<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета опитування</title>
</head>
<body>
<h1>Опитування: Улюблені технології</h1>

<form action="submit.php" method="POST">
    <label>Ім’я:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>1. Який ваш улюблений фронтенд-фреймворк?</label><br>
    <select name="q1">
        <option value="React">React</option>
        <option value="Vue">Vue</option>
        <option value="Angular">Angular</option>
        <option value="Інше">Інше</option>
    </select><br><br>

    <label>2. Улюблена мова програмування?</label><br>
    <input type="text" name="q2"><br><br>

    <label>3. Скільки годин на тиждень ви програмуєте?</label><br>
    <input type="number" name="q3" min="0"><br><br>

    <label>4. Які технології хочете вивчити далі?</label><br>
    <textarea name="q4" rows="3" cols="30"></textarea><br><br>

    <button type="submit">Надіслати</button>
</form>

</body>
</html>
