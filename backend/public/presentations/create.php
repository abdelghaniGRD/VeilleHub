<?php 
    require __DIR__ . '/../../config/database.php';

    $erreur="";

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $learner_id=$_POST["apprenant_id"];
        $subject_id=$_POST["sujet_id"];
        $presentation_date=$_POST["date_presentation"];
        
        
        if($learner_id!="" && $subject_id!="" && $presentation_date!= "" )
        {
            $insertQuery=$pdo->prepare(
                    "insert into presentations(learner_id,subject_id,presentation_date) 
                    values(UUID_TO_BIN(:learner_id),UUID_TO_BIN(:subject_id),:presentation_date)
                    ;");

            $insertQuery->execute([":learner_id"=>$learner_id,
                                   ":subject_id"=> $subject_id,
                                   ":presentation_date"=>$presentation_date
                                   ]);

            header("Location: index.php?msg=added");
            exit;
        }else{
            $erreur = "Veuillez remplir tous les champs.";

        }
    }

    // get subjects
    $getSubjectsQuery="SELECT BIN_TO_UUID(id) as id, title from subjects";

    $subjectsQueryStmt=$pdo->query($getSubjectsQuery);

    $subjects=$subjectsQueryStmt->fetchAll(PDO::FETCH_ASSOC);

    // get learners

    $getLearnersQuery="SELECT BIN_TO_UUID(id) as id, name from learners";

    $learnersQueryStmt=$pdo->query($getLearnersQuery);

    $learners=$learnersQueryStmt->fetchAll(PDO::FETCH_ASSOC);

    

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier une présentation · VeilleHub</title>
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
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if($erreur !="") :?>
<div class="alert alert-error">
    <ul>
        <li><?= $erreur ?></li>
    </ul>
</div>

<?php endif ?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                <select id="apprenant_id" name="apprenant_id">
                    <option value="">— Choisir un apprenant —</option>

                    <?php foreach($learners as $v) :?>

                    <option value="<?= $v["id"] ?>"><?= $v["name"] ?></option>
                    
                    <?php endforeach ;?>
                </select>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <option value="">— Choisir un sujet —</option>
                    <?php foreach($subjects as $v) :?>

                        <option value="<?= $v["id"] ?>"><?= $v["title"] ?></option>
                        <!-- <option value="2">Yassine Amrani</option> -->

                    <?php endforeach ;?>
                </select>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
