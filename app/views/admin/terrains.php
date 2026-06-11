<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Terrains</title>


</head>

<body>

<div class="container">

<h1>Terrains</h1>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="nom" placeholder="Nom terrain" required>
<input type="text" name="emplacement" placeholder="Emplacement">
<input type="number" name="prix" placeholder="Prix/heure" required>
<input type="text" name="localisation" placeholder="Localisation (ville / lien map)">
<input type="file" name="image" required>

<button type="submit" name="add">Ajouter</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Image</th>
<th>Nom</th>
<th>Emplacement</th>
<th>Localisation</th>
<th>Prix</th>
<th>Action</th>
</tr>

<?php if (isset($terrains) && is_array($terrains)): ?>

    <?php foreach ($terrains as $t): ?>
    <tr>
        <td><?= $t['id'] ?></td>

        <td>
            <?php if (!empty($t['image'])): ?>
                <img src="../uploads/<?= $t['image'] ?>" width="100">
            <?php endif; ?>
        </td>

      <td><?= $t['nom'] ?></td>
<td><?= $t['emplacement'] ?></td>
<td><?= $t['localisation'] ?></td>
<td><?= $t['prix'] ?> DH</td>

        <td>
            <a href="?delete=<?= $t['id'] ?>">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>

<?php endif; ?>

</table>

</div>

</body>
</html>