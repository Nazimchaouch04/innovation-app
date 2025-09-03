<?php
// Activation de l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrer la session une seule fois
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuration des chemins
// Configuration des chemins
define('BASE_URL', '/innovation_app/');
define('CSS_PATH', BASE_URL . 'assets/css/');
define('JS_PATH', BASE_URL . 'assets/js/');
define('IMG_PATH', BASE_URL . 'assets/images/');

// Autoloader pour les classes
spl_autoload_register(function ($class_name) {
    $directories = ['controllers/', 'models/', 'config/'];
    foreach ($directories as $directory) {
        $file = __DIR__ . '/' . $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Inclusion manuelle des classes
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Theme.php';
require_once 'models/Idea.php';
require_once 'models/Evaluation.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/AdminController.php';
require_once 'controllers/EmployeeController.php';
require_once 'controllers/EvaluatorController.php';

// Initialisation de la base de données
$database = new Database();
$db = $database->getConnection();

// Routage
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Vérification de l'authentification
$adminActions = ['admin_dashboard', 'admin_users', 'admin_themes', 'admin_ideas'];
$employeeActions = ['employee_dashboard', 'submit_idea', 'view_idea'];
$evaluatorActions = ['evaluator_dashboard', 'evaluate_idea'];

if (in_array($action, $adminActions) && (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin')) {
    header('Location: ' . BASE_URL . 'index.php?action=login');
    exit();
}

if (in_array($action, $employeeActions) && (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee')) {
    header('Location: ' . BASE_URL . 'index.php?action=login');
    exit();
}

if (in_array($action, $evaluatorActions) && (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'evaluator')) {
    header('Location: ' . BASE_URL . 'index.php?action=login');
    exit();
}

// Dispatch des actions
switch ($action) {
    case 'login':
        $authController = new AuthController($db);
        $authController->login();
        break;
    case 'logout':
        $authController = new AuthController($db);
        $authController->logout();
        break;
    case 'admin_dashboard':
        $adminController = new AdminController($db);
        $adminController->dashboard();
        break;
    case 'admin_users':
        $adminController = new AdminController($db);
        $adminController->manageUsers();
        break;
    case 'admin_themes':
        $adminController = new AdminController($db);
        $adminController->manageThemes();
        break;
    case 'admin_ideas':
        $adminController = new AdminController($db);
        $adminController->manageIdeas();
        break;
    case 'employee_dashboard':
        $employeeController = new EmployeeController($db);
        $employeeController->dashboard();
        break;
    case 'submit_idea':
        $employeeController = new EmployeeController($db);
        $employeeController->submitIdea();
        break;
    case 'view_idea':
        $id = isset($_GET['id']) ? $_GET['id'] : die('ID manquant');
        $employeeController = new EmployeeController($db);
        $employeeController->viewIdea($id);
        break;
    case 'evaluator_dashboard':
        $evaluatorController = new EvaluatorController($db);
        $evaluatorController->dashboard();
        break;
    case 'evaluate_idea':
        $id = isset($_GET['id']) ? $_GET['id'] : die('ID manquant');
        $evaluatorController = new EvaluatorController($db);
        $evaluatorController->evaluateIdea($id);
        break;
    default:
        header('Location: ' . BASE_URL . 'index.php?action=login');
        break;
}
?>