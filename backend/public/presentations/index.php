<?php 
  require __DIR__ . '/../../config/database.php';

// 1. Handle POST actions FIRST (before fetching data)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $id = $_POST["id"] ?? "";
  
  if ($id !== "") {
     
      // Delete the subject (Note: MySQL DELETE syntax doesn't use 'AS s' unless specified before FROM)
      $deleteStmt = $pdo->prepare("DELETE FROM learners WHERE id = UUID_TO_BIN(:id)");

      $deleteStmt->execute([":id" => $id]);

      $deletedRows = $deleteStmt->rowCount();

    if($deletedRows>0)
    {
        // Redirect with success status
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=deleted");
        exit;
            
    }else{
        // Redirect with error status
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=not_deleted");
        exit;

    }
      
  }
}

$erreur ="";

$success="";

$presentationsQuery=" SELECT BIN_TO_UUID(p.id) as id,
                      BIN_TO_UUID(p.learner_id) as learner_id,
                      BIN_TO_UUID(p.subject_id) as subject_id,
                      p.presentation_date,
                      p.grade,
                      p.feedback,
                      l.name,
                      s.title

                from presentations as p
                INNER JOIN learners as l
                ON l.id=p.learner_id

                INNER JOIN subjects as s
                ON p.subject_id=s.id
                ;";

$presentationsStmt=$pdo->query($presentationsQuery);

$presentations=$presentationsStmt->fetchAll(PDO::FETCH_ASSOC);

$msg=$_GET["msg"] ?? '';

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<?php if($msg==='added'):?>
    <div class="alert alert-success">La présentation a bien été enregistrée.</div>

<?php elseif($msg==='updated'):?>
    <div class="alert alert-success">La présentation mise a jour enregistrée.</div>

<?php endif ?>


<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($presentations as $v) :?>

            <tr>
                <td><?= $v["presentation_date"] ?></td>
                <td><?= $v["name"] ?></td>
                <td><?= $v["title"] ?></td>
                <td>                  
                    <span class="badge badge-green">
                         <?= $v["grade"] ? $v["grade"] . " / 20 " : "Non noté" ?> 
                    </span>
                    
                </td>
                <td><?= $v["feedback"] ?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?= $v["id"] ?>">Noter</a>
                    <form method="post" action="#">
                        <input type="hidden" name="id" value="<?= $v["id"] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>

        <?php endforeach ;?>
           
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
