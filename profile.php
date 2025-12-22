<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
      <?php include 'config.php';
      include 'pageLogin.php';
      include 'includes/navbarConnecte.php'; ?>

<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="text-primary">Bienvenue <?= $_SESSION['username'] ?></h3>

      <ul class="list-group mt-3">
        <li class="list-group-item">
          <strong>Date d’inscription :</strong> <?= $_SESSION['inscription_date'] ?>
        </li>
      </ul>

      <a href="contacts.php" class="btn btn-primary mt-4">
        Gérer mes contacts
      </a>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>