<?php require_once 'config.php';?>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="index.php">
      ConnectSys
    </a>
<?= $_SESSION['username'] ?>
    <div class="collapse navbar-collapse justify-content-end">
        
          <a class="btn btn-primary" href="profile.php">Profil</a>
            <a class="btn btn-primary" href="contacts.php">Contacts</a>
            <a class="btn btn-danger" href="logout.php">Déconnexion</a>
    </div>
  </div>
</nav>
