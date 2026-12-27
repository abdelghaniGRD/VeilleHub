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

$learnersQuery="
            select BIN_TO_UUID(l.id) as id, l.name, l.email, l.class_name
            from learners as l;";

$learnersStmt=$pdo->query($learnersQuery);

$learners=$learnersStmt->fetchAll(PDO::FETCH_ASSOC);

$msg=$_GET["msg"] ?? '';

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<?php if($msg==='deleted'):?>
    <div class="alert alert-success">L'apprenant a bien été supprimer.</div>
            
    <?php elseif($msg==='not_deleted') :?>
        <!-- Message d'erreur -->
        <div class="alert alert-error">
            Erreur au suppression de L'apprenant.
        </div>
        
    <?php elseif($msg==='added') :?>
        <div class="alert alert-success">
            L'apprenant a été ajouté avec succès.
        </div>

        <?php elseif($msg==='modifie') :?>
        <div class="alert alert-success">
            L'apprenant a été mise a jour avec succès.
        </div>
    
<?php endif ?>


<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($learners as $v) :?>
                <tr>
                    <td><?= htmlspecialchars(explode(" ",$v["name"])[0])?> </td>
                    <td><?= htmlspecialchars(explode(" ",$v["name"])[1])?></td>
                    <td><?= htmlspecialchars($v["email"])?></td>
                    <td><span class="badge"><?= htmlspecialchars($v["class_name"])?></span></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=<?= $v["id"]?>">Modifier</a>
                        <form method="post" action="#">
                            <input type="hidden" name="id" value="<?= $v["id"]?>">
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
