<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Application de gestion pour centre de loisirs Cap Loisirs">
    <title>Cap Loisirs</title>
    <link rel="stylesheet" href="/css/navigation.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/dashboard.css">
    <link rel="stylesheet" href="/css/seances.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="top-bar">
            <button class="menu-toggle" onclick="toggleSidebar()" aria-label="Ouvrir le menu">
                <i class="fas fa-bars"></i>
            </button>
            <div class="logo">Cap Loisirs</div>
            <div class="user-menu" aria-label="Menu utilisateur">
                <i class="fas fa-user-circle"></i>
            </div>
        </div>
        <h1 class="page-title">
            <i class="fas fa-<?php echo isset($pageIcon) ? $pageIcon : 'home'; ?>"></i>
            <span><?php echo $pageTitle ?? 'Dashboard'; ?></span>
        </h1>
    </header>

    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <div class="overlay" onclick="toggleSidebar()"></div>
    
    <main class="container">
