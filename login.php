<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
    <title>Page de connection</title>
</head>
<body>
  <?php include 'config.php';
  require 'includes/navbar.php';
  ?>
 
    <div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="text-center text-primary mb-4">Connexion</h3>

          <form method="POST" action="profile.php">
            <div class="mb-3">
              <label class="form-label">Nom d’utilisateur</label>
              <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Mot de passe</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Connexion</button>
          </form>

          <p class="text-center mt-3">
            <a href="register.php">Créer un compte</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>