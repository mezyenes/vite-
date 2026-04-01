<?php include "../app/views/layout/header.php"; ?>

<div class="container mt-5 text-white">

<h2>Créer menu</h2>

<form method="POST" action="index.php?page=store_menu">

    <input type="text" name="name" placeholder="Nom" class="form-control mb-2">

    <textarea name="description" class="form-control mb-2"></textarea>

    <input type="number" name="price" class="form-control mb-2">

    <button class="btn btn-success">Créer</button>

</form>

</div>

<?php include "../app/views/layout/footer.php"; ?>