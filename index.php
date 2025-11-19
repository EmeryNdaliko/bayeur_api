

<?php
// Simple front controller for BAYEUR API
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");


require_once __DIR__ . '/config/database.php';
// require_once __DIR__ . '/routes.php';
// Basic router responds to GET/POST and dispatches to closures defined in routes.php

// Very small router for demo purposes.
$method = $_SERVER['REQUEST_METHOD'] ?? '';

$uri = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

$segments = explode('/', $uri);
$resource = $segments[1] ?? null; // ex: "user"
$action   = $segments[2] ?? null; // ex: "update" "list"
$id       = $segments[3] ?? null; // ex: "12"


// Basic example endpoints:
// if ($method === 'GET' && empty($resource)) {
//     echo json_encode(array(['status' => 'BAYEUR API', 'version' => '0.1', 'message' => 'Welcome to the BAYEUR API']));
//     exit;
// }



switch ($resource) {
    case '/':
        // Basic example endpoints:
        if ($method === 'GET') {
            echo json_encode(array(['status' => 'BAYEUR API', 'version' => '0.1', 'message' => 'Welcome to the BAYEUR API', 'resource' => $x]));
            exit;
        }

        break;
    case 'locataire':

        require_once __DIR__ . '/app/controller/locateurController.php';
        require_once __DIR__ . '/app/models/LocataireModel.php';

        $locController = new LocataireController();

        if ($method === "GET" && $action === "list") {
            $data = $locController->getAll();
            echo json_encode(['status' => '200', 'message' => 'liste de locataire', 'data' => $data]);
            exit;
        }
        // AJOUT DU NOUVEAU LOCATAIRE
        else if ($method === "POST" && $action === "insert") {
            $dataForm = json_decode(file_get_contents('php://input'), true);

            $res = $locController->insert(LocataireModel::fromArray($dataForm));
            echo json_encode($res ? ['status' => '200', 'message' => 'Ajout du locataire reussi', 'data' => []] : ['status' => '500', 'message' => 'impossible d\'ajouter un locataire',]);
            exit;
        } else if ($method === "PUT" && $action === "edit") {
            $dataForm = json_decode(file_get_contents('php://input'), true);

            $res = $locController->update(LocataireModel::fromArray($dataForm));
            echo json_encode($res ? ['status' => '200', 'message' => 'Modification reussi du locataire', 'data' => []] : ['status' => '500', 'message' => 'impossible de modifier un locataire',]);
            exit;
        }
         else {
            echo json_encode(['status' => '404', 'message' => 'action introuvable', 'data' => []]);
        }

        break;


    case 'propriete':


        if ($method === 'GET' && $resource === '/properties') {
            require_once __DIR__ . '/app/models/PropertyModel.php';
            $db = (new Database())->getConnection();
            $model = new PropertyModel($db);
            $props = $model->getAll();
            echo json_encode($props);
            exit;
        }

        if ($method === 'POST' && $resource === '/properties') {
            // Add simple property
            $input = json_decode(file_get_contents('php://input'), true);
            require_once __DIR__ . '/app/models/PropertyModel.php';
            $db = (new Database())->getConnection();
            $model = new PropertyModel($db);
            $created = $model->create($input);
            echo json_encode(['created' => $created]);
            exit;
        }

        // Fallback
        http_response_code(404);
        echo json_encode(['error' => 'Not found', 'uri' => $resource]);

        break;

    default:
        echo json_encode(array(['status' => '404', 'message' => 'action introuvable', 'data' => []]));
        break;
}



?>
