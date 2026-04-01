<?php include "layout/header.php"; ?>

<div class="container text-white mt-5" style="max-width:500px;">

    <h2 class="text-info text-center mb-4">Inscription</h2>

    <!-- FORM REGISTER -->
    <form method="POST" action="index.php?page=register">

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" placeholder="Votre nom" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Votre email" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="Votre mot de passe" required>
        </div>

        <button class="btn btn-info w-100">S'inscrire</button>

    </form>

    <p class="text-center mt-3">
        Déjà un compte ?
        <a href="index.php?page=login" class="text-info">Connexion</a>
    </p>

</div>

<?php include "layout/footer.php"; ?>