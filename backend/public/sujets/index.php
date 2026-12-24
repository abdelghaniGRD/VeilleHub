<?php 
    require __DIR__ . '/../../config/database.php';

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
            select s.title, s.category, s.difficulty,t.name 
            from subjects as s
            inner join trainers as t
            on t.id=s.trainer_id
            ;";

$subjectsStmt=$pdo->query($subjectsQuery);

$subjects=$subjectsStmt->fetchAll(PDO::FETCH_ASSOC);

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
          <a href="../sujets/index.html">Sujets</a>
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
        <a class="btn" href="../sujets/create.html">+ Ajouter un sujet</a>
      </div>

      <!-- Message de succès -->
      <div class="alert alert-success">Le sujet a bien été enregistré.</div>

      <!-- Message d'erreur -->
      <div class="alert alert-error">
        Ce sujet a déjà été présenté : il ne peut pas être supprimé.
      </div>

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
                <a class="btn btn-light btn-sm" href="../sujets/edit.html?id=1"
                  >Modifier</a
                >
                <form method="post" action="#">
                  <input type="hidden" name="id" value="1" />
                  <button class="btn btn-danger btn-sm" type="submit">
                    Supprimer
                  </button>
                </form>
              </td>
            </tr>

            <?php endforeach ;?>
            <tr>
              <td>Docker pour les débutants</td>
              <td><span class="badge">Outils</span></td>
              <td><span class="badge badge-green">Facile</span></td>
              <td>Karim Alaoui</td>
              <td class="actions">
                <a class="btn btn-light btn-sm" href="../sujets/edit.html?id=1"
                  >Modifier</a
                >
                <form method="post" action="#">
                  <input type="hidden" name="id" value="1" />
                  <button class="btn btn-danger btn-sm" type="submit">
                    Supprimer
                  </button>
                </form>
              </td>
            </tr>
            <tr>
              <td>Les jointures SQL</td>
              <td><span class="badge">Base de données</span></td>
              <td><span class="badge badge-amber">Moyen</span></td>
              <td>Nadia Chraibi</td>
              <td class="actions">
                <a class="btn btn-light btn-sm" href="../sujets/edit.html?id=2"
                  >Modifier</a
                >
                <form method="post" action="#">
                  <input type="hidden" name="id" value="2" />
                  <button class="btn btn-danger btn-sm" type="submit">
                    Supprimer
                  </button>
                </form>
              </td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
    <!-- Pied de page -->
    <footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
  </body>
</html>
