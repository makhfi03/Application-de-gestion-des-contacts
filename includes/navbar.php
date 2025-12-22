<?php require_once 'config.php';
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="index.php">
      ConnectSys
    </a>

    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <!-- Utilisateur NON connecté -->
        <li class="nav-item">
          <a class="nav-link" href="login.php">Connexion</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-primary ms-2" href="register.php">Inscription</a>
        </li>
        
      </ul>
    </div>
  </div>
</nav>
