<?php
require __DIR__ . '/../config/database.php';

$statsQuery = "SELECT
    (SELECT COUNT(*) FROM learners) AS learners_count,
    (SELECT COUNT(*) FROM subjects) AS subjects_count,
    (SELECT COUNT(*) FROM presentations) AS presentations_count,
    (SELECT AVG(grade) FROM presentations WHERE grade IS NOT NULL) AS average_note";
$stats = $pdo->query($statsQuery)->fetch(PDO::FETCH_ASSOC);

$subjectAverages = $pdo->query("SELECT s.title, AVG(p.grade) AS average_grade, COUNT(p.grade) AS graded_count
    FROM subjects AS s
    LEFT JOIN presentations AS p ON p.subject_id = s.id
    GROUP BY s.id, s.title
    ORDER BY average_grade DESC, s.title ASC")->fetchAll(PDO::FETCH_ASSOC);

$topLearners = $pdo->query("SELECT l.name, AVG(p.grade) AS average_grade, COUNT(p.grade) AS graded_count
    FROM learners AS l
    INNER JOIN presentations AS p ON p.learner_id = l.id
    WHERE p.grade IS NOT NULL
    GROUP BY l.id, l.name
    ORDER BY average_grade DESC, graded_count DESC, l.name ASC
    LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

$presentationsByCategory = $pdo->query("SELECT s.category, COUNT(p.id) AS presentation_count
    FROM subjects AS s
    LEFT JOIN presentations AS p ON p.subject_id = s.id
    GROUP BY s.category
    ORDER BY s.category")->fetchAll(PDO::FETCH_ASSOC);

$subjectsNeverPresented = $pdo->query("SELECT s.title, s.difficulty
    FROM subjects AS s
    LEFT JOIN presentations AS p ON p.subject_id = s.id
    WHERE p.id IS NULL
    ORDER BY s.title")->fetchAll(PDO::FETCH_ASSOC);

$learnersWithoutPresentations = $pdo->query("SELECT l.name
    FROM learners AS l
    LEFT JOIN presentations AS p ON p.learner_id = l.id
    WHERE p.id IS NULL
    ORDER BY l.name")->fetchAll(PDO::FETCH_ASSOC);

$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatGrade = static fn($value): string => $value === null ? '—' : number_format((float) $value, 2, ',', '');
$difficultyLabels = [1 => 'Facile', 2 => 'Moyen', 3 => 'Difficile'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.php">Apprenants</a>
            <a href="presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
    <div class="page-head">
        <div>
            <h1>Statistiques</h1>
            <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
        </div>
    </div>

    <section class="kpis">
        <div class="kpi"><div class="kpi-value"><?= $escape($stats['learners_count']) ?></div><div class="kpi-label">Apprenants</div></div>
        <div class="kpi"><div class="kpi-value"><?= $escape($stats['subjects_count']) ?></div><div class="kpi-label">Sujets de veille</div></div>
        <div class="kpi"><div class="kpi-value"><?= $escape($stats['presentations_count']) ?></div><div class="kpi-label">Présentations</div></div>
        <div class="kpi"><div class="kpi-value"><?= $escape($formatGrade($stats['average_note'])) ?></div><div class="kpi-label">Note moyenne / 20</div></div>
    </section>

    <div class="grid-2">
        <section class="card">
            <h2>Note moyenne par sujet</h2>
            <ul class="list">
                <?php foreach ($subjectAverages as $subject): ?>
                    <li><span><?= $escape($subject['title']) ?></span><strong><?= $escape($formatGrade($subject['average_grade'])) ?><?= $subject['average_grade'] !== null ? ' / 20' : '' ?></strong></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card">
            <h2>Top 3 des apprenants</h2>
            <ul class="list">
                <?php if (!$topLearners): ?>
                    <li><span>Aucune présentation notée pour le moment.</span></li>
                <?php else: ?>
                    <?php foreach ($topLearners as $rank => $learner): ?>
                        <li><span><?= $rank + 1 ?>. <?= $escape($learner['name']) ?></span><strong><?= $escape($formatGrade($learner['average_grade'])) ?> / 20</strong></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>

        <section class="card">
            <h2>Présentations par catégorie</h2>
            <ul class="list">
                <?php foreach ($presentationsByCategory as $row): ?>
                    <li><span><?= $escape($row['category']) ?></span><strong><?= $escape($row['presentation_count']) ?></strong></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card">
            <h2>Sujets jamais présentés</h2>
            <ul class="list">
                <?php if (!$subjectsNeverPresented): ?>
                    <li><span>Tous les sujets ont déjà été présentés.</span></li>
                <?php else: ?>
                    <?php foreach ($subjectsNeverPresented as $subject): ?>
                        <li><span><?= $escape($subject['title']) ?></span><span class="badge badge-<?= $escape(match ((int) $subject['difficulty']) { 1 => 'green', 2 => 'amber', 3 => 'red', default => '' }) ?>"><?= $escape($difficultyLabels[(int) $subject['difficulty']] ?? 'Inconnue') ?></span></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>

        <section class="card">
            <h2>Apprenants sans présentation</h2>
            <ul class="list">
                <?php if (!$learnersWithoutPresentations): ?>
                    <li><span>Tous les apprenants ont une présentation.</span></li>
                <?php else: ?>
                    <?php foreach ($learnersWithoutPresentations as $learner): ?>
                        <li><span><?= $escape($learner['name']) ?></span><span class="badge badge-red">0 présentation</span></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>
    </div>
</main>
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
