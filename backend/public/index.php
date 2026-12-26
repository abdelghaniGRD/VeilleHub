<?php 
    require __DIR__ . '/../config/database.php';

    // $message=_get

    $query="SELECT
        (SELECT COUNT(*) FROM trainers) AS trainers_count,
        (SELECT COUNT(*) FROM learners) AS learners_count,
        (SELECT COUNT(*) FROM subjects) AS subjects_count,
        (SELECT COUNT(*) FROM presentations) AS presentations_count,
        (SELECT AVG(grade) FROM presentations) AS average_note
         ";

$stmt=$pdo->query($query);


$stats=$stmt->fetch(PDO::FETCH_ASSOC);

$top3query="
            select l.name,p.grade from
             presentations as p
              inner join learners as l 
              on l.id=p.learner_id  
              order by grade desc
               limit 3;";

$top3stmt=$pdo->query($top3query);

$top3=$top3stmt->fetchAll(PDO::FETCH_ASSOC);


$PresByCatQuery="
                select s.category,count(p.id) as number 
                from presentations as p
                inner join subjects as s
                on p.subject_id=s.id
                group by s.category;
                ";

$PresByCatStmt=$pdo->query($PresByCatQuery);

$PresByCat=$PresByCatStmt->fetchAll(PDO::FETCH_ASSOC);

$learnersWithoutPrQr=" select l.name, count(p.id) as presentations from learners as l left join presentations as p on l.id=p.learner_id group by l.id having presentations=0 ;";

$learnersWithoutPrStmt=$pdo->query($learnersWithoutPrQr);

$learnersWithoutPr=$learnersWithoutPrStmt->fetchAll(PDO::FETCH_ASSOC);


$subjectsNeverPresentedQRY="select s.title ,count(p.id) as presentations from subjects as s left join presentations as p on p.subject_id=s.id group by s.id having presentations=0;";

$subjectsNeverPresentedStmt=$pdo->query($subjectsNeverPresentedQRY);

$subjectsNeverPresented=$subjectsNeverPresentedStmt->fetchAll(PDO::FETCH_ASSOC);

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
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.html">Apprenants</a>
            <a href="presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?= $stats["learners_count"]?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $stats["subjects_count"]?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $stats["presentations_count"]?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $stats["average_note"]?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <li><span>Docker pour les débutants</span><strong>16.5</strong></li>
            <li><span>Les jointures SQL</span><strong>15.0</strong></li>
            <li><span>Git : les branches</span><strong>13.8</strong></li>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <li><span>1. <?= $top3[0]["name"] ?></span><strong><?= $top3[0]["grade"] ?></strong></li>
            <li><span>2. <?= $top3[1]["name"] ?></span><strong><?= $top3[1]["grade"] ?></strong></li>
            <li><span>3. <?= $top3[2]["name"] ?></span><strong><?= $top3[2]["grade"] ?></strong></li>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($PresByCat as $v) :?>

                <li><span><?= htmlspecialchars($v["category"]) ?></span><strong><?= htmlspecialchars($v["number"]) ?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">

            <?php foreach($subjectsNeverPresented as $v) :?>
                <li>
                    <span><?= htmlspecialchars($v["title"]) ?></span>
                    <span class="badge badge-amber">Moyen</span>
                </li>

            <?php endforeach ;?>
            <li><span>Accessibilité web</span><span class="badge badge-green">Facile</span></li>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach($learnersWithoutPr as $v) :?>

                <li><span><?= htmlspecialchars($v["name"]) ?></span><span class="badge badge-red">0 présentation</span></li>
                
            <?php endforeach;?>

        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
