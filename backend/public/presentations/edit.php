<?php 
    require __DIR__ . '/../../config/database.php';

    $id=$_GET['id'];

    $erreur="";

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $note=$_POST["note"];
        $feedback=$_POST["feedback"];
        
        if($note >=0 && $note <=20)
        {
            $insertQuery=$pdo->prepare(
                    "UPDATE presentations as p set
                        p.grade=:grade,
                        p.feedback=:feedback
                        where p.id=UUID_TO_BIN(:id)");

            $insertQuery->execute([":grade"=>$note,
                                   ":feedback"=> $feedback,
                                   ":id"=>$id
                                   ]);

            header("Location: index.php?msg=updated");
            exit;
        }else{
            $erreur = "La note doit être un nombre entre 0 et 20.";

        }
    }


// get subjects
    $getPresentationQuery="SELECT BIN_TO_UUID(p.id) as id,
                            p.presentation_date,
                            p.grade,
                            p.feedback,
                            l.name,
                            s.title
                            from presentations as p
                            INNER JOIN learners as l
                            on l.id=p.learner_id       
                            INNER JOIN subjects as s 
                            on s.id=p.subject_id
                            where p.id=UUID_TO_BIN(:id)";

    
$presentationQueryStmt=$pdo->prepare($getPresentationQuery);

    $presentationQueryStmt->execute(['id'=>$id]);

    $presentation=$presentationQueryStmt->fetch(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<?php if($erreur != ""):?>
<!-- Message d'erreur -->
<div class="alert alert-error">
    
    <ul>
        <li><?= $erreur ?></li>
    </ul>
</div>

<?php endif ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="2">

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly"><?= $presentation["name"] ?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?= $presentation["title"] ?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?= $presentation["presentation_date"] ?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="<?= $presentation["grade"] ?>" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…">
                <?= $presentation["feedback"] ?>
            </textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
