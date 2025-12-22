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

  <?php require 'pageContacts.php';
  include 'includes/navbarConnecte.php';
  ?>

<div class="col-md-7">
  <h5 class="text-primary">Mes Contacts</h5>

  <table class="table table-striped">
    <thead class="table-light">
      <?php for($i = 0; $i<1; $i++) : ?>
    <tr>
      <?php foreach($result[$i] as $key => $value) : ?>
        <th scope="col">
          <?= $key ?> 
        </th>
        <?php endforeach ?>
    </tr>
    <?php endfor ?>
    </thead>
    <tbody>
     <?php for($i = 0; $i<count($result); $i++) : ?>
  <tr>
    <?php foreach($result[$i] as $key => $value) : ?>
    <td>
       <?= $value ?>
      </td>
        
        <?php endforeach ?>
        <td>
          <a href="#" class="btn btn-sm btn-warning">Modifier</a>
          <a href="#" class="btn btn-sm btn-danger">Supprimer</a>
        </td>
      </tr>
      <?php endfor ?>
    </tbody>
  </table>
</div>
<div class="col-md-5">
  <h4 class="text-success">Ajouter / Modifier</h4>

  <form method="POST" action="contacts.php">
    <input type="text" name="firstname" class="form-control mb-2" placeholder="Nom" required>
    <input type="text" name="lastname" class="form-control mb-2" placeholder="Prenom" required>
    <input type="number" name="phone" class="form-control mb-2" placeholder="Téléphone">
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

    <button type="submit" class="btn btn-success w-100">Enregistrer</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>