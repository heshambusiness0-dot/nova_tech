<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$adminUser = getCurrentUser();
if (!isset($adminPage)) $adminPage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | NovaTech Admin' : 'NovaTech Admin Panel' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= baseUrl('css/style.css') ?>" rel="stylesheet">
</head>
<body>

<div class="admin-layout">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <a href="<?= baseUrl('admin/') ?>" class="sidebar-brand">
                <i class="bi bi-hexagon-fill"></i>
                <span>Nova<strong>Tech</strong></span>
            </a>
            <span class="sidebar-badge">Admin</span>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <span class="nav-section-title">Main</span>
                <a href="<?= baseUrl('admin/') ?>" class="sidebar-link <?= $adminPage === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?= baseUrl('admin/products.php') ?>" class="sidebar-link <?= $adminPage === 'products' ? 'active' : '' ?>">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Products</span>
                </a>
                <a href="<?= baseUrl('admin/orders.php') ?>" class="sidebar-link <?= $adminPage === 'orders' ? 'active' : '' ?>">
                    <i class="bi bi-receipt"></i>
                    <span>Orders</span>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-title">Store</span>
                <a href="<?= baseUrl() ?>" class="sidebar-link" target="_blank">
                    <i class="bi bi-shop"></i>
                    <span>View Store</span>
                    <i class="bi bi-box-arrow-up-right" style="font-size: 0.7rem; margin-left: auto;"></i>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-title">Account</span>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="sidebar-user-name"><?= sanitize($adminUser['name']) ?></div>
                        <div class="sidebar-user-email"><?= sanitize($adminUser['email']) ?></div>
                    </div>
                </div>
                <a href="<?= baseUrl('logout.php') ?>" class="sidebar-link sidebar-link-danger">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle" onclick="document.querySelector('.admin-layout').classList.toggle('sidebar-collapsed')">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-title">
                <h5><?= isset($pageTitle) ? sanitize($pageTitle) : 'Dashboard' ?></h5>
            </div>
            <div class="topbar-actions">
                <span class="admin-email-badge">
                    <i class="bi bi-envelope-fill"></i>
                    <?= getAdminEmail() ?>
                </span>
            </div>
        </header>

        <div class="admin-content">
