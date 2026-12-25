<?php 
    require __DIR__ . '/../../config/database.php';

    $id=$_GET['id'];

    $query="SELECT s.title,s.category,s.difficulty,t.name,s.description,BIN_TO_UUID(s.trainer_id) as trainer_id
             from subjects as s
             inner join trainers t 
             on s.trainer_id=t.id
             where s.id=UUID_TO_BIN(:id)";

    $stmt=$pdo->prepare($query);

    $stmt->execute(['id'=>$id]);

    $subject=$stmt->fetch(PDO::FETCH_ASSOC);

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

        if($titre!="" && $categorie!="" && $trainer_id!= "" && $description!= "")
        {
            $updateQuery=$pdo->prepare("update subjects 
            set title = ?,category=?,difficulty=?, description =?,trainer_id=UUID_TO_BIN(?)
             where id=UUID_TO_BIN(?)");

            $updateQuery->execute([$titre,$categorie,$difficult,$description,$trainer_id,$id]);

            header("Location: index.php?msg=modifie");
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
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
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
        <input type="hidden" name="id" value="1">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= $subject["title"] ?>">
        </div>
        
        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <?php foreach ($categories as $value=>$label):?>

                        <option value="<?= htmlspecialchars($value) ?>" <?= $subject["category"]===$value ? "selected": "" ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>

                    <?php endforeach ;?>
              
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                <?php foreach ($difficulty as $value=>$label):?>

                    <option value="<?= htmlspecialchars($value) ?>" <?= $subject["difficulty"]===$value ? "selected": "" ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>

                <?php endforeach ;?>
                </select>
            </div>

        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
            <?php foreach ($trainers as $v):?>

                <option value="<?= htmlspecialchars($v["id"]) ?>" <?= $subject["trainer_id"]===$v["id"] ? "selected": "" ?>>
                    <?= htmlspecialchars($v["name"]) ?>
                </option>

            <?php endforeach ;?>
                
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= $subject["description"] ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
