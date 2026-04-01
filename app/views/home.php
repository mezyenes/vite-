<?php include "layout/header.php"; ?>

<!-- HERO SECTION -->
<div class="container text-white mt-5">

    <div class="text-center p-5 bg-dark rounded">

        <h1 class="text-info">Vite & Gourmand</h1>

        <p>
            Votre restaurant rapide préféré 🍔🍕🥗
        </p>

    </div>

</div>

<!-- A PROPOS -->
<div class="container text-white mt-5">

    <h2 class="text-info">À propos</h2>

    <p>
        Nous livrons vos plats rapidement avec amour ❤️
    </p>

</div>

<!-- ⭐ AVIS CLIENTS -->
<div class="container text-white mt-5">

    <h2 class="text-info">Avis clients</h2>

    <div class="row mt-3">

        <?php if(!empty($reviews)): ?>

            <?php foreach($reviews as $review): ?>

                <div class="col-md-4">

                    <div class="card bg-dark text-white p-3 mb-3">

                        <h5 class="text-info">
                            <?= $review['name'] ?>
                        </h5>

                        <p>
                            ⭐ <?= $review['rating'] ?>/5
                        </p>

                        <p>
                            <?= $review['comment'] ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Aucun avis pour le moment.</p>

        <?php endif; ?>

    </div>

</div>

<?php include "layout/footer.php"; ?>