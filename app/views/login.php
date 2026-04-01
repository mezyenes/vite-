<?php include "layout/header.php"; ?>

<div class="container text-white mt-5" style="max-width:500px;">

    <h2 class="text-info text-center mb-4">Connexion</h2>

    <!-- FORM LOGIN -->
    <form method="POST" action="index.php?page=login">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Entrer votre email" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="Entrer votre mot de passe" required>
        </div>

        <button class="btn btn-info w-100">Se connecter</button>

    </form>

    <p class="text-center mt-3">
        Pas de compte ?
        <a href="index.php?page=register" class="text-info">Inscription</a>
    </p>

</div>

<?php include "layout/footer.php"; ?>