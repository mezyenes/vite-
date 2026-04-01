<?php include "layout/header.php"; ?>

<div class="container text-white mt-4">
    <h2 class="text-info">Menu</h2>

    <div class="row">

        <?php foreach($menus as $menu): ?>

            <div class="col-md-4">

                <div class="card bg-dark text-white p-3 mb-3">

                    <h4><?= $menu['name'] ?></h4>

                    <p><?= $menu['description'] ?></p>

                    <p><strong><?= $menu['price'] ?> €</strong></p>

                    <a href="index.php?page=menu_detail&id=<?= $menu['id'] ?>"
                       class="btn btn-info">
                        Afficher détails
                    </a>

                  <a href="index.php?page=order&menu_id=<?= $menu['id'] ?>" class="btn btn-success">
    Commander
</a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>
</div>

<?php include "layout/footer.php"; ?>