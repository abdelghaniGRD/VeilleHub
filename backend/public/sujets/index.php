<?php 
  require __DIR__ . '/../../config/database.php';


// 1. Handle POST actions FIRST (before fetching data)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $id = $_POST["id"] ?? "";
  
  if ($id !== "") {
      $countStmt = $pdo->prepare("SELECT COUNT(p.id) FROM presentations AS p WHERE p.subject_id = UUID_TO_BIN(:id)");
      $countStmt->execute([":id" => $id]);
      $count = $countStmt->fetchColumn();
      
      if ($count > 0) {
          // Redirect with error status
          header("Location: " . $_SERVER['PHP_SELF'] . "?msg=error_presented");
          exit;
      } else {
          // Delete the subject (Note: MySQL DELETE syntax doesn't use 'AS s' unless specified before FROM)
          $deleteStmt = $pdo->prepare("DELETE FROM subjects WHERE id = UUID_TO_BIN(:id)");
          $deleteStmt->execute([":id" => $id]);

          // Redirect with success status
          header("Location: " . $_SERVER['PHP_SELF'] . "?msg=deleted");
          exit;
      }
  }
}


$erreur ="";

$success="";

$query="SELECT
              (SELECT COUNT(*) FROM trainers) AS trainers_count,
              (SELECT COUNT(*) FROM learners) AS learners_count,
              (SELECT COUNT(*) FROM subjects) AS subjects_count,
              (SELECT COUNT(*) FROM presentations) AS presentations_count,
              (SELECT AVG(grade) FROM presentations) AS average_note
      ";

$stmt=$pdo->query($query);

$stats=$stmt->fetch(PDO::FETCH_ASSOC);

$subjectsQuery="
            select BIN_TO_UUID(s.id) as id, s.title, s.category, s.difficulty,t.name 
            from subjects as s
            inner join trainers as t
            on t.id=s.trainer_id
            ;";

$subjectsStmt=$pdo->query($subjectsQuery);

$subjects=$subjectsStmt->fetchAll(PDO::FETCH_ASSOC);

$msg=$_GET["msg"] ?? '';

?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css" />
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
          <h1>Sujets de veille</h1>
          <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
        </div>
        <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
      </div>

      
          <?php if($msg==='deleted'):?>
            <div class="alert alert-success">Le sujet a bien été supprimé.</div>
          <?php elseif($msg==='error_presented') :?>
            <!-- Message d'erreur -->
            <div class="alert alert-error">
                Ce sujet a déjà été présenté : il ne peut pas être supprimé.
            </div>
          <?php endif ?>
      

      <!-- Tableau des sujets -->
      <section class="card table-wrap">
        <table>
          <thead>
            <tr>
              <th>Titre</th>
              <th>Catégorie</th>
              <th>Difficulté</th>
              <th>Proposé par</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>

          <?php foreach($subjects as $v) :?>
            <tr>
              <td><?= htmlspecialchars($v["title"]) ?></td>

              <td>
                <span class="badge"><?= htmlspecialchars($v["category"]) ?></span>
              </td>

              <td>
                <span class="badge badge-<?= 
                      match((int)$v["difficulty"]){
                        1 => 'green',
                        2 => 'amber',
                        3 => 'red',
                        default => '',
                      }
                  ?>
                ">
                  <?= 
                      match((int)$v["difficulty"]){
                        1 => 'Facile',
                        2 => 'Med',
                        3 => 'Difficile',
                        default => '',
                      }
                  ?>
                </span>
              </td>

              <td><?= htmlspecialchars($v["name"]) ?></td>

              <td class="actions">
                <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?= $v["id"] ?>"
                  >Modifier</a
                >
                <form method="post" action="#">
                  <input type="hidden" name="id" value="<?= $v["id"] ?>" />
                  <button class="btn btn-danger btn-sm" type="submit">
                    Supprimer
                  </button>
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
