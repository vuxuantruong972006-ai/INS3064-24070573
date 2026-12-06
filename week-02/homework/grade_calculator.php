
<?php
// Student data
$students = [
    ['name' => 'Alice Nguyen', 'scores' => [85, 92, 78, 90]],
    ['name' => 'Bob Tran', 'scores' => [70, 65, 80, 72]],
    ['name' => 'Charlie Le', 'scores' => [100, 100, 100, 100]],
    ['name' => 'David Pham', 'scores' => [75, 75, 75, 75]],
    ['name' => 'Emma Hoang', 'scores' => [0, 50, 60, 70]],
    ['name' => 'Frank Vu', 'scores' => [90, 90, 90, 90]],
    ['name' => 'Grace Do', 'scores' => [60, 65, 60, 65]]
];

// Calculate average using a for loop
function calculateAverage($scores) {
    $total = 0;

    for ($i = 0; $i < count($scores); $i++) {
        $total += $scores[$i];
    }

    return round($total / count($scores), 1);
}

// Assign letter grade
function assignGrade($average) {
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

// Calculate student results
$results = [];

foreach ($students as $student) {
    $average = calculateAverage($student['scores']);

    $results[] = [
        'name' => $student['name'],
        'scores' => $student['scores'],
        'average' => $average,
        'highest' => max($student['scores']),
        'lowest' => min($student['scores']),
        'grade' => assignGrade($average)
    ];
}

// Sort by average in descending order
usort($results, function ($a, $b) {
    return $b['average'] <=> $a['average'];
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>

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
            padding: 30px;
        }

        main {
            max-width: 1000px;
            margin: 35px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #d1d5db;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 15px;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f1f5f9;
        }

        .grade {
            font-weight: bold;
            border-radius: 6px;
            padding: 6px 15px;
            display: inline-block;
        }

        .grade-A { background: #dcfce7; color: #166534; }
        .grade-B { background: #dbeafe; color: #1d4ed8; }
        .grade-C { background: #fef9c3; color: #854d0e; }
        .grade-D { background: #ffedd5; color: #c2410c; }
        .grade-F { background: #fee2e2; color: #dc2626; }

        footer {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>Student Grade Calculator</h1>
    <p>INS3064 - Week 02 - Homework 02</p>
</header>

<main>
    <h2>Student Results</h2>
    <p>Total students: <?= count($results) ?></p>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Name</th>
                <th>Scores</th>
                <th>Average</th>
                <th>Highest</th>
                <th>Lowest</th>
                <th>Grade</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($results as $index => $student): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= $student['name'] ?></td>
                <td><?= implode(', ', $student['scores']) ?></td>
                <td><?= number_format($student['average'], 1) ?></td>
                <td><?= $student['highest'] ?></td>
                <td><?= $student['lowest'] ?></td>
                <td>
                    <span class="grade grade-<?= $student['grade'] ?>">
                        <?= $student['grade'] ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<footer>
    <p>Vu Xuan Truong | Student ID: 25070573</p>
</footer>

</body>
</html>

