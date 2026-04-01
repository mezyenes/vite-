<?php include "layout/header.php"; ?>

<div class="container text-white mt-5">

    <h2 class="text-info">Laisser un avis</h2>

    <?php
    $order_id = $_GET['order_id'] ?? null;

    if(!$order_id){
        echo "<div class='alert alert-danger'>Commande introuvable</div>";
        exit;
    }
    ?>

    <form method="POST" action="index.php?page=add_review">

        <input type="hidden" name="order_id"
               value="<?= htmlspecialchars($order_id, ENT_QUOTES, 'UTF-8') ?>">

        <div class="mb-3">
            <label>Note (1 à 5)</label>
            <input type="number" name="rating" min="1" max="5"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Commentaire</label>
            <textarea name="comment" class="form-control" required></textarea>
        </div>

        <button class="btn btn-primary">
            Envoyer
        </button>

    </form>

</div>

<?php include "layout/footer.php"; ?>