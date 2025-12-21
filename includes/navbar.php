<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="index.php">
      Gestion des Contacts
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

        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            <?= $_SESSION['username'] ?>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="profile.php">Profil</a></li>
            <li><a class="dropdown-item" href="contacts.php">Contacts</a></li>
            <li><hr></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Déconnexion</a></li>
          </ul>
        </li>
        
      </ul>
    </div>
  </div>
</nav>
