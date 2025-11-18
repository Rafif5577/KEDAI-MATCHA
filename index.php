<?php
if(session_status() !== PHP_SESSION_ACTIVE) session_start();
if(($_GET['x'] ?? '') == 'home') 
  {
    $page = "home.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'profil') 
{
    $page = "profile.php";
    include "main.php";
}
elseif(($_GET['x'] ?? '') == 'ubahpass') 
{
    $page = "ubah_password.php";
    include "main.php";
}
elseif(($_GET['x'] ?? '') == 'order') 
{
    $page = "order.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'orderitem') 
{
    $page = "orderitem.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'edit_order') 
{
    $page = "edit_order_page.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'delete_order') 
{
    $page = "delete_order_page.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'dapur')
{
    if($_SESSION['level_kedaimatcha'] == 1 or $_SESSION['level_kedaimatcha'] == 4 ){
        $page = "dapur.php";
        include "main.php";
    } else { 
        $page = "home.php";
        include "main.php";
    }
    
} 
elseif(($_GET['x'] ?? '') == 'viewitem') 
{
    $page = "viewitem.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'user') 
{
    if($_SESSION['level_kedaimatcha'] == 1){
    $page = "user.php";
    include "main.php";
    } else {
    $page = "home.php";
    include "main.php";
    }
} 
elseif(($_GET['x'] ?? '') == 'setting') 
{
    $page = "setting.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'view_user') 
{
    if($_SESSION['level_kedaimatcha'] == 1){
        // Validate username before loading page
        if (empty($_GET['username'] ?? '')) {
            header('Location: index.php?x=user');
            exit();
        }
        $page = "view_user_page.php";
        include "main.php";
    } else {
        $page = "home.php";
        include "main.php";
    }
} 
elseif(($_GET['x'] ?? '') == 'edit_user') 
{
    if($_SESSION['level_kedaimatcha'] == 1){
        // Validate username before loading page
        if (empty($_GET['username'] ?? '')) {
            header('Location: index.php?x=user');
            exit();
        }
        $page = "edit_user_page.php";
        include "main.php";
    } else {
        $page = "home.php";
        include "main.php";
    }
} 
elseif(($_GET['x'] ?? '') == 'delete_user') 
{
    if($_SESSION['level_kedaimatcha'] == 1){
        // Validate username before loading page
        if (empty($_GET['username'] ?? '')) {
            header('Location: index.php?x=user');
            exit();
        }
        $page = "delete_user_page.php";
        include "main.php";
    } else {
        $page = "home.php";
        include "main.php";
    }
} 
elseif(($_GET['x'] ?? '') == 'reset_password') 
{
    if($_SESSION['level_kedaimatcha'] == 1){
        // Validate username before loading page
        if (empty($_GET['username'] ?? '')) {
            header('Location: index.php?x=user');
            exit();
        }
        $page = "reset_password_page.php";
        include "main.php";
    } else {
        $page = "home.php";
        include "main.php";
    }
} 
elseif(($_GET['x'] ?? '') == 'report') 
{
    if($_SESSION['level_kedaimatcha'] == 1){
    $page = "report.php";
    include "main.php";
    } else {
    $page = "home.php";
    include "main.php";
    }
} 
elseif(($_GET['x'] ?? '') == 'menu') 
{
    $page = "menu.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'setting') 
{
    $page = "setting.php";
    include "main.php";
} 
elseif(($_GET['x'] ?? '') == 'login') 
{
    include "login.php";
} 
elseif(($_GET['x'] ?? '') == 'logout') 
{
    include "proses/proses_logout.php";
} 
else 
{
    $page = "home.php";
    include "main.php";
}
?>