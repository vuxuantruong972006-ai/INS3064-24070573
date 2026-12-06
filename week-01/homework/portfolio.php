
<?php
// Personal information
$name = "Vũ Xuân Trường";
$studentID = "24070573";
$bio = "I am a university student interested in web development. I enjoy learning new technologies and improving my programming skills.";

$education1 = "High School";
$education2 = "VNU International School";

// Technical skills
$skills = [
    "HTML" => "Intermediate",
    "CSS" => "Intermediate",
    "PHP" => "Beginner",
    "JavaScript" => "Beginner"
];

$hobbies = ["Music", "Travelling", "Photography"];

date_default_timezone_set("Asia/Ho_Chi_Minh");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $name . " - Portfolio" ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #334155;
            margin: 0;
        }

        header {
            background: #1e3a8a;
            color: white;
            text-align: center;
            padding: 35px;
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1e3a8a;
            display: grid;
            place-items: center;
            margin: auto;
            font-size: 16px;
        }

        main {
            max-width: 800px;
            margin: 25px auto;
            padding: 15px;
        }

        section {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #d1d5db;
        }

        h2 {
            color: #2563eb;
        }

        li {
            padding: 7px;
        }

        footer {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Personal profile -->
<header>
    <div class="avatar">My Photo</div>
    <h1><?= $name ?></h1>
    <p><?= "Student ID: " . $studentID ?></p>
</header>

<main>
    <section>
        <h2>About Me</h2>
        <p><?= $bio ?></p>
    </section>

    <section>
        <h2>Education</h2>
        <ul>
            <li><?= $education1 ?></li>
            <li><?= $education2 ?></li>
        </ul>
    </section>

    <!-- Technical skills -->
    <section>
        <h2>Technical Skills</h2>
        <ul>
            <?php foreach ($skills as $skill => $level): ?>
                <li><?= "$skill - $level" ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section>
        <h2>Hobbies and Interests</h2>
        <ul>
            <?php foreach ($hobbies as $hobby): ?>
                <li><?= $hobby ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
</main>

<!-- Dynamic timestamp -->
<footer>
    <p>Last updated: <?= date('d M Y, H:i') ?></p>
</footer>

</body>
</html>
