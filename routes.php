<?php

// Very small router for demo purposes.
$method = $_SERVER['REQUEST_METHOD'];

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

$segments = explode('/', $uri);
$resource = $segments[1] ?? null; // ex: "user"
$action   = $segments[2] ?? null; // ex: "update" "list"
$id       = $segments[3] ?? null; // ex: "12"


// Basic example endpoints:
if ($method === 'GET' && ($resource === '/' || $resource === '')) {
    echo json_encode(array(['status' => 'BAYEUR API', 'version' => '0.1', 'message' => 'Welcome to the BAYEUR API', 'resource' => $x]));
    exit;
}


switch ($resource) {
    case '/':
        // Basic example endpoints:
        if ($method === 'GET') {
            echo json_encode(array(['status' => 'BAYEUR API', 'version' => '0.1', 'message' => 'Welcome to the BAYEUR API', 'resource' => $x]));
            exit;
        }

        break;
    case 'locataire':
        if ($method === "GET" && $action === "list") {
            echo json_encode(array(['status' => '200', 'message' => 'Welcome to the BAYEUR API']));
            exit;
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
        # code...
        break;
}
