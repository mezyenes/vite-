<?php include "../app/views/layout/header.php"; ?>

<div class="container mt-5 text-white">

    <h2>Créer un employé</h2>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success">
            Employé créé ✔
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=store_employe">

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary">
            Créer employé
        </button>

    </form>

</div>

<?php include "../app/views/layout/footer.php"; ?>