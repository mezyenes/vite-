<?php include "../app/views/layout/header.php"; ?>

<div class="container mt-5 text-white">

    <h2>Gestion des menus</h2>

    <a href="index.php?page=create_menu_form" class="btn btn-success mb-3">
        Ajouter menu
    </a>

    <table class="table table-dark table-bordered">

        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>

        <?php foreach($menus as $menu): ?>
        <tr>
            <td><?= $menu['name'] ?></td>
            <td><?= $menu['description'] ?></td>
            <td><?= $menu['price'] ?> €</td>
            <td>
                <a href="index.php?page=edit_menu&id=<?= $menu['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="index.php?page=delete_menu&id=<?= $menu['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

<?php include "../app/views/layout/footer.php"; ?>