<?php
// démarrer session si pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vite & Gourmand</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0b1a2b;">

<nav class="navbar navbar-dark bg-dark px-3">

    <!-- LOGO -->
    <a class="navbar-brand text-info fw-bold" href="index.php?page=home">
        Vite & Gourmand
    </a>

    <div class="d-flex align-items-center">

        <!-- MENU PUBLIC -->
        <a href="index.php?page=menu" class="text-white me-3">
            Menu
        </a>

        <?php if(isset($_SESSION['user'])): ?>

            <!-- MES COMMANDES -->
            <a href="index.php?page=my_orders" class="text-white me-3">
                Mes commandes
            </a>

            <!-- 👨‍💼 ESPACE EMPLOYÉ -->
            <?php if($_SESSION['user']['role'] == 'employe'): ?>
                <a href="index.php?page=employee_orders"
                   class="text-warning me-3">
                    Espace Employé
                </a>
            <?php endif; ?>

            <!-- 🛠️ ADMIN -->
            <?php if($_SESSION['user']['role'] == 'admin'): ?>

                <!-- 🔥 AJOUT DU BOUTON GESTION DES MENUS (ICI) -->
                <a href="index.php?page=admin_menus"
                   class="btn btn-info btn-sm me-2">
                    Gérer les menus
                </a>
                <!-- 🔥 FIN AJOUT -->

                <a href="index.php?page=create_employe_form"
                   class="btn btn-warning btn-sm me-3">
                    Admin Panel
                </a>

            <?php endif; ?>

            <!-- NOM USER -->
            <span class="text-info me-3">
                Bonjour, <?= htmlspecialchars($_SESSION['user']['name']) ?>
            </span>

            <!-- LOGOUT -->
            <a href="index.php?page=logout" class="btn btn-danger btn-sm">
                Déconnexion
            </a>

        <?php else: ?>

            <!-- NON CONNECTÉ -->
            <a href="index.php?page=login" class="text-white me-3">
                Login
            </a>

            <a href="index.php?page=register" class="text-white">
                Register
            </a>

        <?php endif; ?>

    </div>

</nav>