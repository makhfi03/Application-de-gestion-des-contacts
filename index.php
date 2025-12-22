<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; 

?>

<div class="container text-center mt-5">
  <h1 class="text-primary">Bienvenue</h1>
  <p class="text-muted">Gérez vos contacts simplement et en sécurité</p>

  <a href="register.php" class="btn btn-success btn-lg me-2">S’inscrire</a>
  <a href="login.php" class="btn btn-outline-primary btn-lg">Connexion</a>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
