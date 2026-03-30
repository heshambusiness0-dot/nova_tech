<?php

if (!isset($currentPage)) $currentPage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="NovaTech - Premium electronics and gadgets. Shop the latest laptops, headphones, smartphones, and accessories at unbeatable prices.">
    <title><?= isset($pageTitle) ? $pageTitle . ' | NovaTech' : 'NovaTech - Premium Electronics Store' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= baseUrl('css/style.css') ?>" rel="stylesheet">
</head>
<body>

<div id="toastContainer"></div>

<nav class="navbar navbar-expand-lg nova-navbar" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="<?= baseUrl() ?>">
            Nova<span>Tech</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= baseUrl() ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'products' ? 'active' : '' ?>" href="<?= baseUrl('products.php') ?>">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= baseUrl('about.php') ?>">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" href="<?= baseUrl('contact.php') ?>">Contact</a>
                </li>
            </ul>
            
            <div class="navbar-actions">
                <a href="<?= baseUrl('cart.php') ?>" class="nav-link cart-icon-wrapper" id="navCartBtn">
                    <i class="bi bi-bag-fill"></i>
                    <span class="cart-badge" id="cartBadge">0</span>
                </a>

                <?php if (isLoggedIn()): ?>
                <div class="dropdown">
                    <button class="user-nav-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="userDropdown">
                        <div class="user-nav-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <span class="user-nav-name d-none d-lg-inline"><?= sanitize($_SESSION['user_name']) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end nova-dropdown">
                        <li class="dropdown-header">
                            <div class="dropdown-user-info">
                                <strong><?= sanitize($_SESSION['user_name']) ?></strong>
                                <small><?= sanitize($_SESSION['user_email']) ?></small>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if (isAdmin()): ?>
                        <li>
                            <a class="dropdown-item" href="<?= baseUrl('admin/') ?>">
                                <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        <li>
                            <a class="dropdown-item dropdown-item-danger" href="<?= baseUrl('logout.php') ?>">
                                <i class="bi bi-box-arrow-left me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?= baseUrl('login.php') ?>" class="nav-link auth-link <?= $currentPage === 'login' ? 'active' : '' ?>">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span class="d-none d-lg-inline">Login</span>
                </a>
                <a href="<?= baseUrl('register.php') ?>" class="btn-nova btn-primary-nova btn-sm-nova nav-register-btn">
                    <i class="bi bi-person-plus"></i>
                    <span>Sign Up</span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main>
