<?php
// includes/auth/middleware.php

/**
 * Middleware para requerir autenticación
 */
function requireAuth($redireccionar = true)
{
    global $auth;

    if (!$auth->check()) {
        if ($redireccionar) {
            $_SESSION['error'] = "Debes iniciar sesión para acceder a esta página";
            header('Location: ' . BASE_URL . '/login.php');
            exit;
        }
        return false;
    }
    return true;
}

/**
 * Middleware para requerir rol de administrador
 */
function requireAdmin($redireccionar = true)
{
    global $auth;

    if (!$auth->esAdmin()) {
        if ($redireccionar) {
            $_SESSION['error'] = "No tienes permisos de administrador";
            header('Location: ' . BASE_URL . '/acceso_denegado.php');
            exit;
        }
        return false;
    }
    return true;
}

/**
 * Middleware para requerir rol de vendedor o admin
 */
function requireVendedor($redireccionar = true)
{
    global $auth;

    if (!($auth->esVendedor() || $auth->esAdmin())) {
        if ($redireccionar) {
            $_SESSION['error'] = "No tienes permisos para acceder a esta sección";
            header('Location: ' . BASE_URL . '/acceso_denegado.php');
            exit;
        }
        return false;
    }
    return true;
}

/**
 * Middleware para requerir rol de cliente
 */
function requireCliente($redireccionar = true)
{
    global $auth;

    if (!($auth->esCliente() || $auth->esAdmin() || $auth->esVendedor())) {
        if ($redireccionar) {
            $_SESSION['error'] = "Debes ser cliente para acceder a esta sección";
            header('Location: ' . BASE_URL . '/acceso_denegado.php');
            exit;
        }
        return false;
    }
    return true;
}
