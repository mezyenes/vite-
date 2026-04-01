<?php include "../app/views/layout/header.php"; ?>

<div class="container mt-5 text-white">

<h2>Modifier menu</h2>

<form method="POST" action="index.php?page=update_menu">

    <input type="hidden" name="id" value="<?= $menu['id'] ?>">

    <input type="text" name="name" value="<?= $menu['name'] ?>" class="form-control mb-2">

    <textarea name="description" class="form-control mb-2"><?= $menu['description'] ?></textarea>

    <input type="number" name="price" value="<?= $menu['price'] ?>" class="form-control mb-2">

    <button class="btn btn-warning">Modifier</button>

</form>

</div>

<?php include "../app/views/layout/footer.php"; ?>