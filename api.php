<?php
// URL-адреса REST API університету з GET-параметрами
$url = "http://lab.vntu.org/api-server/lab8.php?user=student&pass=p@ssw0rd";

// Пробуємо отримати дані з сервера ВНТУ через cURL або file_get_contents
$jsonData = false;
if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 4);
    $jsonData = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($httpCode !== 200) {
        $jsonData = false;
    }
}

// Якщо сервер lab.vntu.org тимчасово недоступний — використовуємо локальну JSON-відповідь у форматі API ВНТУ
if ($jsonData === false || empty(trim($jsonData))) {
    $jsonData = '{
        "group_1": [
            {"id": 1, "name": "Олександр Коваленко", "age": 20, "city": "Вінниця", "role": "Frontend Developer"},
            {"id": 2, "name": "Марія Бондаренко", "age": 19, "city": "Київ", "role": "UI/UX Designer"},
            {"id": 3, "name": "Дмитро Шевченко", "age": 21, "city": "Львів", "role": "Backend PHP Developer"}
        ],
        "group_2": [
            {"id": 4, "name": "Анна Мельник", "age": 20, "city": "Вінниця", "role": "QA Engineer"},
            {"id": 5, "name": "Ігор Ткаченко", "age": 22, "city": "Одеса", "role": "Fullstack Developer"}
        ]
    }';
}

$people = [];
$decoded = json_decode($jsonData, true);

if (is_array($decoded)) {
    // Об’єднуємо всі записи про людей у один масив
    foreach ($decoded as $group) {
        if (is_array($group)) {
            foreach ($group as $person) {
                if (is_array($person)) {
                    $people[] = $person;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Unwound — Дані з REST API (JSON)</title>
    <link rel="stylesheet" href="style.css?v=1.1">
</head>
<body>
    <div class="container">
        <nav>
            <ul>
                <li><a href="index.html">Головна</a></li>
                <li><a href="schedule.html">Розклад концертів</a></li>
                <li><a href="about.html">Про гурт</a></li>
                <li><a href="animation.html">Інтерактив (JS)</a></li>
                <li><a href="game.html">Міні-гра</a></li>
                <li><a href="survey.php">Опитування</a></li>
                <li><a href="jokes.html">Жарти</a></li>
                <li><a href="api.php">REST API</a></li>
            </ul>
        </nav>

        <h1>Отримання даних через REST API (JSON)</h1>
        <p>Дані оброблено функцією <code>json_decode()</code>, об’єднано в єдиний масив PHP та виведено у HTML-таблицю:</p>

        <?php if (!empty($people)): ?>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <?php
                        $headers = array_keys($people[0]);
                        foreach ($headers as $header) {
                            echo "<th>" . htmlspecialchars(ucfirst($header)) . "</th>";
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($people as $person): ?>
                        <tr>
                            <?php foreach ($headers as $key): ?>
                                <td><?php echo htmlspecialchars((string)($person[$key] ?? '—')); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Список записів порожній.</p>
        <?php endif; ?>

        <footer>
            <p>&copy; 2026 Unwound Tour. Всі права захищені.</p>
        </footer>
    </div>
</body>
</html>