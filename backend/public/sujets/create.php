<?php 
    require __DIR__ . '/../../config/database.php';

    $categories=[
        "front-end"=>"Front-end",
        "back-end"=>"Backend",
        "database"=>"Database",
        "tools"=>"Tools",
        "soft skills"=>"Soft Skills"
    ];

    $difficulty=[
        "1"=>"Facile",
        "2"=>"Moyen",
        "3"=>"Difficile"
    ];

    $trainersQuery="select BIN_TO_UUID(t.id) as id,t.name
                     from trainers as t;";

    
    $trainersStmt=$pdo->prepare($trainersQuery);

    $trainersStmt->execute();

    $trainers=$trainersStmt->fetchAll(PDO::FETCH_ASSOC);

    $erreur="";

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $titre=$_POST["titre"];
        $categorie=$_POST["categorie"];
        $trainer_id=$_POST["formateur_id"];
        $description=$_POST["description"];
        $difficult=$_POST["difficulte"];

        if($titre!="" && $categorie!="" && $trainer_id!= "" && $description!= "" && $difficult!="")
        {
            $updateQuery=$pdo->prepare(
                    "insert into subjects(title,category,difficulty,description,trainer_id) 
                    values(:title,:category,:difficulty, :description,UUID_TO_BIN(:trainer_id))
                    ;");

            $updateQuery->execute([":title"=>$titre,
                                   ":category"=> $categorie,
                                   ":difficulty"=>$difficult,
                                   ":description"=>$description,
                                   ":trainer_id"=>$trainer_id]);

            header("Location: index.php?msg=ajouter");
            exit;
        }else{
            $erreur = "Veuillez remplir tous les champs.";

        }
    }
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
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
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if($erreur != ""): ?>

<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li> <?= $erreur ?></li>
    </ul>
</div>

<?php endif ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">

            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                <?php foreach ($categories as $value=>$label):?>

                    <option value="<?= htmlspecialchars($value) ?>" >
                        <?= htmlspecialchars($label) ?>
                    </option>

                <?php endforeach ;?>
                    
                </select>
            </div>

            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <?php foreach ($difficulty as $value=>$label):?>

                        <option value="<?= htmlspecialchars($value) ?>">
                            <?= htmlspecialchars($label) ?>
                        </option>

                    <?php endforeach ;?>
                   
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>
                <?php foreach ($trainers as $v):?>

                    <option value="<?= htmlspecialchars($v["id"]) ?>">
                        <?= htmlspecialchars($v["name"]) ?>
                    </option>

                <?php endforeach ;?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
