<?php include "layout/header.php"; ?>

<div class="container text-white mt-5">
    <h2>Commande</h2>

    <form method="POST">

        <input class="form-control mb-2" name="address" placeholder="Adresse" required>

        <input class="form-control mb-2" name="time" type="time" required>

        <label>Quantité</label>
        <input type="number" name="quantity" value="1" min="1" class="form-control mb-3" required>

        <button class="btn btn-info">Valider commande</button>

    </form>
</div>

<?php include "layout/footer.php"; ?>