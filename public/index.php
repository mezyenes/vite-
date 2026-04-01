<?php

session_start();

require_once "../config/database.php";

// Controllers
require_once "../app/controllers/HomeController.php";
require_once "../app/controllers/AuthController.php";
require_once "../app/controllers/MenuController.php";
require_once "../app/controllers/OrderController.php";
require_once "../app/controllers/ReviewController.php";
require_once "../app/controllers/AdminController.php";
require_once "../app/controllers/AdminMenuController.php";


$page = $_GET['page'] ?? 'home';

switch($page){

    case 'home':
        (new HomeController())->index();
        break;

    case 'login':
        (new AuthController())->login();
        break;

    case 'register':
        (new AuthController())->register();
        break;

    case 'menu':
        (new MenuController())->index();
        break;

    case 'order':
        (new OrderController())->create();
        break;

        case 'my_orders':
    (new OrderController())->myOrders();
    break;


    case 'logout':
    (new AuthController())->logout();
    break;




    case 'employee_orders':
    (new OrderController())->employeeOrders();
    break;

case 'update_status':
    (new OrderController())->updateStatus();
    break;


    case 'add_review':
    (new ReviewController())->add();
    break;


    case 'review_form':
    require_once "../app/controllers/ReviewController.php";
    (new ReviewController())->form();
    break;

case 'create_employe_form':
    $controller = new AdminController();
    $controller->createEmployeForm();
    break;

case 'store_employe':
    $controller = new AdminController();
    $controller->storeEmploye();
    break;



    case 'admin_menus':
    (new AdminMenuController())->index();
    break;

case 'create_menu_form':
    (new AdminMenuController())->createForm();
    break;

case 'store_menu':
    (new AdminMenuController())->store();
    break;

case 'edit_menu':
    (new AdminMenuController())->editForm();
    break;

case 'update_menu':
    (new AdminMenuController())->update();
    break;

case 'delete_menu':
    (new AdminMenuController())->delete();
    break;







    


    default:
        echo "404";
}