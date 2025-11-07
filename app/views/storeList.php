<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>

<title>Liste des ressources</title>

</head>

<body>

<h1>Liste des ressources</h1>
<a href="../public/logout">Se déconnecter</a>


<table id="store">
  <thead>
    <tr>
      <th scope="col" name="id">ID</th>
      <th scope="col" name="name">Nom</th>
      <th scope="col" name="description">Description</th>
      <th scope="col" name="price">Prix</th>
      <th scope="col">Quantité</th>
      <th scope="col">Date de creation</th>
      <th scope="col">Date de mise à jour</th>
      <th scope="col"></th>
      <th scope="col"></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($resources as $resource): ?>
    <tr>
    <form action="../public/edit?id=<?php echo $resource['id']; ?>" method="post">
        <td><?php echo htmlspecialchars($resource['id']); ?></td>
        <td>
            <div hidden><?php echo htmlspecialchars($resource['name']); ?></div>
            <input type="text" id="resourceName" name="resourceName" value="<?php echo htmlspecialchars($resource['name']); ?>"/>
        </td>
        <td>
            <div hidden><?php echo htmlspecialchars($resource['description']); ?></div>
            <input type="text" id="resourceDescription" name="resourceDescription" value="<?php echo htmlspecialchars($resource['description']); ?>"/>
        </td>
        <td data-order="<?php echo htmlspecialchars($resource['price']); ?>">
            <div hidden><?php echo htmlspecialchars($resource['price']); ?></div>
            <input type="number" step="0.01" id="resourcePrice" name="resourcePrice" value="<?php echo htmlspecialchars($resource['price']); ?>"/>
        </td>
         <td>
            <div hidden><?php echo htmlspecialchars($resource['quantity']); ?></div>
            <input type="number" id="resourceQuantity" name="resourceQuantity" value="<?php echo htmlspecialchars($resource['quantity']); ?>"/>
        </td>
        <td><?php echo htmlspecialchars($resource['create_date']); ?>"</td>
        <td><?php echo htmlspecialchars($resource['update_date']); ?>"</td>
        <td><button type="submit">Editer</button></td>
        <td><a href="../public/delete?id=<?php echo $resource['id']; ?>">Supprimer</a></td>
    </form>
    </tr>
    <?php endforeach; ?>
</table>

<ul>

<form method="POST" action="add.php">

<input type="text" name="resourceName" placeholder="Nom">
<input type="text" name="resourceDescription" placeholder="Description">
<input type="number" step="0.01"name="resourcePrice" placeholder="Prix">
<input type="number" name="resourceQuantity" placeholder="Quantité">

<button type="submit">Ajouter</button>

</form>

<script>
     $(document).ready(function () {
      $('#store').DataTable({
         "columnDefs": [
            { "orderable": false, "targets": [7,8] }
        ]
      });
    }); 
</script>

</body>
</html>