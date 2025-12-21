<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
<div class="col-md-7">
  <h4 class="text-primary">Mes Contacts</h4>

  <table class="table table-striped">
    <thead class="table-light">
      <tr>
        <th>Nom</th>
        <th>Téléphone</th>
        <th>Email</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Ahmed</td>
        <td>+212600000</td>
        <td>ahmed@mail.com</td>
        <td>
          <a href="#" class="btn btn-sm btn-warning">Modifier</a>
          <a href="#" class="btn btn-sm btn-danger">Supprimer</a>
        </td>
      </tr>
    </tbody>
  </table>
</div>
<div class="col-md-5">
  <h4 class="text-success">Ajouter / Modifier</h4>

  <form method="POST">
    <input type="text" name="name" class="form-control mb-2" placeholder="Nom" required>
    <input type="text" name="phone" class="form-control mb-2" placeholder="Téléphone">
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <textarea name="address" class="form-control mb-3" placeholder="Adresse"></textarea>

    <button class="btn btn-success w-100">Enregistrer</button>
  </form>
</div>
