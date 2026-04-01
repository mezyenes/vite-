<?php include "layout/header.php"; ?>

<div class="container text-white mt-5">

    <h2 class="text-info">Mes commandes</h2>

    <?php if(empty($orders)): ?>
        <div class="alert alert-warning mt-3">
            Aucune commande pour le moment
        </div>
    <?php endif; ?>

    <div class="row mt-3">

        <?php foreach($orders as $order): ?>

            <div class="col-md-6">

                <div class="card bg-dark text-white p-3 mb-3">

                    <h5>Commande #<?= $order['id'] ?></h5>

                    <p><strong>Adresse :</strong> <?= $order['address'] ?></p>

                    <p><strong>Heure :</strong> <?= $order['delivery_time'] ?></p>

                    <p>
                        <strong>Status :</strong>

                        <?php if($order['status'] == 'pending'): ?>
                            <span class="text-warning">En attente</span>
                        <?php else: ?>
                            <span class="text-success">Livré</span>
                        <?php endif; ?>
                    </p>

                    <?php if($order['status'] == 'delivered'): ?>
                        <a href="index.php?page=review_form&order_id=<?= $order['id'] ?>"
                           class="btn btn-info">
                            Laisser un avis
                        </a>
                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include "layout/footer.php"; ?>