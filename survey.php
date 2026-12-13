<?php
date_default_timezone_set('Europe/Kyiv');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $q1 = htmlspecialchars(trim($_POST['q1'] ?? ''));
    $q2 = htmlspecialchars(trim($_POST['q2'] ?? ''));
    $q3 = htmlspecialchars(trim($_POST['q3'] ?? ''));

    $currentDateTime = date("Y-m-d H:i:s");
    $fileTimestamp = date("Y-m-d_H-i-s");

    $folder = "survey";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filename = $folder . "/survey_" . $fileTimestamp . "_" . rand(10, 99) . ".txt";

    $content = "Дата та час заповнення: " . $currentDateTime . "\n";
    $content .= "Ім'я респондента: " . $name . "\n";
    $content .= "Email: " . $email . "\n";
    $content .= "1. Улюблений альбом Unwound: " . $q1 . "\n";
    $content .= "2. У якому місті плануєте відвідати концерт: " . $q2 . "\n";
    $content .= "3. Яку пісню хочете почути наживо: " . $q3 . "\n";

    if (file_put_contents($filename, $content)) {
        $message = "Дякуємо, <strong>$name</strong>! Вашу відповідь збережено через AJAX.<br>Час та дата заповнення форми: <strong>$currentDateTime</strong>";
    } else {
        $message = "Помилка при збереженні файлу на сервері.";
    }

    // Якщо запит прийшов через AJAX — повертаємо лише відповідь і зупиняємо скрипт
    if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
        echo $message;
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Unwound — Опитування фанатів (AJAX)</title>
    <link rel="stylesheet" href="style.css?v=1.1">
    <style>
        .survey-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }
        .survey-form label {
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 5px;
        }
        .survey-form input, .survey-form select, .survey-form textarea {
            padding: 10px;
            font-size: 15px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }
        .survey-form button {
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
            background-color: #2c3e50;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .survey-form button:hover {
            background-color: #3498db;
        }
        .success-box {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-top: 20px;
            display: none;
        }
    </style>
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

        <h1>Опитування слухачів гурту Unwound</h1>
        <p>Заповніть анкету — дані відправляться на сервер без перезавантаження сторінки (AJAX):</p>

        <!-- Блок для виводу відповіді від сервера -->
        <div class="success-box" id="ajax-response"></div>

        <form class="survey-form" id="surveyForm" onsubmit="sendSurveyAjax(event)">
            <div>
                <label for="name">Ваше ім'я:</label>
                <input type="text" id="name" name="name" required placeholder="Введіть ім'я">
            </div>

            <div>
                <label for="email">Ваш Email:</label>
                <input type="email" id="email" name="email" required placeholder="example@gmail.com">
            </div>

            <div>
                <label for="q1">1. Який ваш улюблений альбом Unwound?</label>
                <select id="q1" name="q1">
                    <option value="Fake Train (1993)">Fake Train (1993)</option>
                    <option value="New Plastic Ideas (1994)">New Plastic Ideas (1994)</option>
                    <option value="Repetition (1996)">Repetition (1996)</option>
                    <option value="Leaves Turn Inside You (2001)">Leaves Turn Inside You (2001)</option>
                </select>
            </div>

            <div>
                <label for="q2">2. У якому місті плануєте відвідати концерт?</label>
                <select id="q2" name="q2">
                    <option value="Київ">Київ</option>
                    <option value="Львів">Львів</option>
                    <option value="Вінниця">Вінниця</option>
                    <option value="Інше місто">Інше місто</option>
                </select>
            </div>

            <div>
                <label for="q3">3. Яку пісню бажаєте почути наживо найбільше?</label>
                <textarea id="q3" name="q3" rows="3" required placeholder="Напишіть назву пісні..."></textarea>
            </div>

            <button type="submit">Надіслати відповідь</button>
        </form>

        <footer>
            <p>&copy; 2026 Unwound Tour. Всі права захищені.</p>
        </footer>
    </div>

    <script>
        function sendSurveyAjax(event) {
            // Забороняємо стандартне перезавантаження сторінки при відправці форми
            event.preventDefault();

            var form = document.getElementById("surveyForm");
            var formData = new FormData(form);
            formData.append("ajax", "1");

            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var responseBox = document.getElementById("ajax-response");
                    responseBox.innerHTML = this.responseText;
                    responseBox.style.display = "block";
                    form.reset(); // Очищуємо поля форми після успішної відправки
                }
            };

            xhttp.open("POST", "survey.php", true);
            xhttp.send(formData);
        }
    </script>
</body>
</html>