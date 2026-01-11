<?php
session_start();

require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../auth/logout.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dao/ticketsDAO.php';
require_once 'show.php';

$listTickets = showAllTickets();

$db = DATABASE::getConnexion();
$ticketsDAO = new ticketsDAO($db);


$status = ['open', 'in_progress', 'closed'];
$priorite = ['low', 'medium', 'high', 'urgent'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newTicket'])) {
  $ticketsDAO->createTicket();
  header('Location: index.php?success=1');
  exit();
}

if (hasAdmin()) {
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $ticketsDAO->deleteTickets();
    header('Location: index.php?success=1');
    exit();
  }
}




?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../public/css/style.css">
  <title>Tickets</title>
</head>

<body>

  <header>
    <div class="container_header_body">
      <div class="container_header_elements">
        <H1>Helpdesk</H1>
        <form method="post">

          <button type="submit" name="logout" id="logout">Déconnexion</button>
        </form>
      </div>
    </div>
  </header>

  <div class="container_title_filter">
    <h1>Liste des tickets</h1>

    <div class="container_right_option">
      <button name="newTicket" id="newTicket">Nouveau ticket</button>
      <select name="filtre" id="">
        <option value="">Filtre</option>
        <option value="priority">Priorité</option>
        <option value="status">Status</option>
        <option value="dateCroissante">Date croissante</option>
        <option value="dateDecroissante">Date Décroissante</option>

      </select>
    </div>
  </div>

  <?php if (hasAdmin()) { ?>
    <div class="container_tableau_ticket">
      <form method="post">
        <table>
          <th>Titre</th>
          <th>Description</th>
          <th>Status</th>
          <th>Priorité</th>
          <th>Crée</th>
          <th>Mise à jour</th>
          <th>Option</th>


          <?php
          foreach ($listTickets as $tickets) {
            echo "<tr>";
            echo "<td>" . $tickets['title'] . "</td>";
            echo "<td>" . $tickets['description'] . "</td>";
            echo "<td>" . $tickets['status'] . "</td>";
            echo "<td>" . $tickets['priority'] . "</td>";
            echo "<td>" . $tickets['created_at'] . "</td>";
            echo "<td>" . $tickets['updated_at'] . "</td>";
            echo '<input type="hidden" name="id_ticket" value="' . $tickets['Id_tickets'] . '">';
            echo "<td><button type='submit' name='delete'>Supprimer</td>";
            echo "</tr>";
          }

          ?>
      </form>
      </table>
    </div>
  <?php } ?>

  <div class="container_create_tickets">
    <section>
      <form method="post">
        <H3>Crée un nouveau ticket</H3>
        <label for="titre">titre</label>
        <input type="text" name="titre" required>
        <label for="description">description</label>
        <input type="text" name="description" required>
        <label for="status">status</label>
        <select name="status">
          <?php foreach ($status as $s): ?>
            <option value="<?= $s ?>"><?= $s ?></option>
          <?php endforeach; ?>
        </select>
        <label for="priorite">priorite</label>
        <select name="priorite">
          <?php foreach ($priorite as $p): ?>
            <option value="<?= $p ?>"><?= $p ?></option>
          <?php endforeach; ?>
        </select>

        <button name="newTicket" type="submit">Nouveau ticket</button>
      </form>
    </section>
  </div>


</body>

</html>