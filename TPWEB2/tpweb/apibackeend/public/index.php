<?php


header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/GestionnaireController.php';
require_once __DIR__ . '/../controllers/OuvrierController.php';
require_once __DIR__ . '/../controllers/TacheController.php';

// --- Database Connection ---
$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/apibackend/public/'; 
if (str_starts_with($requestUri, $basePath)) {
    $requestUri = substr($requestUri, strlen($basePath));
} else {
    $requestUri = ltrim($requestUri, '/');
}


$requestParts = explode('/', trim($requestUri, '/'));

$resource = isset($requestParts[0]) ? $requestParts[0] : '';
$id = isset($requestParts[1]) ? $requestParts[1] : null;
$action = isset($requestParts[2]) ? $requestParts[2] : null;

$data = json_decode(file_get_contents("php://input")); 

// --- Core Routing Logic ---

if ($resource === 'gestionnaires' && $id === 'login' && $method === 'POST') {
    $controller = new GestionnaireController($db);
    $controller->login($data);
    exit();
}

// Main Resource Routing
switch ($resource) {
    case 'gestionnaires':
        $controller = new GestionnaireController($db);
        if ($id && $action) {
            switch ($action) {
                case 'ouvriers': // GET /gestionnaires/{id}/ouvriers
                    if ($method === 'GET') {
                        $controller->getManagedOuvriers($id);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /gestionnaires/{id}/ouvriers."));
                    }
                    break;
                case 'taches': // GET /gestionnaires/{id}/taches
                    if ($method === 'GET') {
                        $controller->getCreatedTasks($id);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /gestionnaires/{id}/taches."));
                    }
                    break;
                default:
                    http_response_code(404); echo json_encode(array("message" => "Action non trouvée pour ce gestionnaire."));
                    break;
            }
        } elseif ($id) {
            switch ($method) {
                case 'GET':
                    $controller->readOne($id);
                    break;
                case 'PUT':
                    $data->id = $id; 
                    $controller->update($data);
                    break;
                case 'DELETE':
                    $controller->delete($id);
                    break;
                default:
                    http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour un gestionnaire spécifique."));
                    break;
            }
        } else {
            switch ($method) {
                case 'GET':
                    $controller->readAll();
                    break;
                case 'POST':
                    $controller->create($data);
                    break;
                default:
                    http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour la collection de gestionnaires."));
                    break;
            }
        }
        break;

    case 'ouvriers':
        $controller = new OuvrierController($db);
        if ($id && $action) {
            switch ($action) {
                case 'taches': // GET /ouvriers/{id}/taches
                    if ($method === 'GET') {
                        $controller->getAssignedTasks($id);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /ouvriers/{id}/taches."));
                    }
                    break;
                case 'manager': // GET /ouvriers/{id}/manager, PUT /ouvriers/{id}/manager
                    if ($method === 'GET') {
                        $controller->getManagerDetails($id);
                    } elseif ($method === 'PUT') {
                        $data->id = $id;
                        $controller->assignToManager($data);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /ouvriers/{id}/manager."));
                    }
                    break;
                default:
                    http_response_code(404); echo json_encode(array("message" => "Action non trouvée pour cet ouvrier."));
                    break;
            }
        } elseif ($id) {
            switch ($method) {
                case 'GET':
                    $controller->readOne($id);
                    break;
                case 'PUT':
                    $data->id = $id;
                    $controller->update($data);
                    break;
                case 'DELETE':
                    $controller->delete($id);
                    break;
                default:
                    http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour un ouvrier spécifique."));
                    break;
            }
        } else {
            switch ($method) {
                case 'GET':
                    $controller->readAll();
                    break;
                case 'POST':
                    $controller->create($data);
                    break;
                default:
                    http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour la collection d'ouvriers."));
                    break;
            }
        }
        break;

    case 'taches':
        $controller = new TacheController($db);
        if ($id && $action) {
            switch ($action) {
                case 'assign': // PUT /taches/{id}/assign {ouvrier_id: X}
                    if ($method === 'PUT') {
                        $data->id = $id;
                        $controller->assignToOuvrier($data);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /taches/{id}/assign."));
                    }
                    break;
                case 'status': // PUT /taches/{id}/status {statut: "Terminée"}
                    if ($method === 'PUT') {
                        $data->id = $id;
                        $controller->updateStatus($data);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /taches/{id}/status."));
                    }
                    break;
                case 'ouvrier': // GET /taches/{id}/ouvrier
                    if ($method === 'GET') {
                        $controller->getAssignedOuvrierDetails($id);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /taches/{id}/ouvrier."));
                    }
                    break;
                case 'gestionnaire': // GET /taches/{id}/gestionnaire
                    if ($method === 'GET') {
                        $controller->getManagerDetails($id);
                    } else {
                        http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour /taches/{id}/gestionnaire."));
                    }
                    break;
                case 'filter': 
                    if ($method === 'GET' && isset($requestParts[3])) {
                        $filterType = $id; 
                        $filterValue = $action;

                        if ($filterType === 'status') {
                            $controller->getTasksByStatus($filterValue);
                        } elseif ($filterType === 'priority') {
                            $controller->getTasksByPriority($filterValue);
                        } else {
                            http_response_code(404); echo json_encode(array("message" => "Type de filtre non reconnu."));
                        }
                    } else {
                         http_response_code(404); echo json_encode(array("message" => "Route de filtre de tâches non valide."));
                    }
                    break;
                default:
                    http_response_code(404); echo json_encode(array("message" => "Action non trouvée pour cette tâche."));
                    break;
            }
        } elseif ($id) {
            
            switch ($method) {
                case 'GET':
                    $controller->readOne($id);
                    break;
                case 'PUT':
                    $data->id = $id;
                    $controller->update($data);
                    break;
                case 'DELETE':
                    $controller->delete($id);
                    break;
                default:
                    http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour une tâche spécifique."));
                    break;
            }
        } else {
            switch ($method) {
                case 'GET':
                    $controller->readAll();
                    break;
                case 'POST':
                    $controller->create($data);
                    break;
                default:
                    http_response_code(405); echo json_encode(array("message" => "Méthode non autorisée pour la collection de tâches."));
                    break;
            }
        }
        break;

    case '': 
        http_response_code(200);
        echo json_encode(array("message" => "Bienvenue dans l'API de gestion des tâches, ouvriers et gestionnaires."));
        break;

    default:
        http_response_code(404);
        echo json_encode(array("message" => "Ressource non trouvée."));
        break;
}
?>