<?php

# PREFLIGHT (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/controllers/wsaa-controller.php';
require_once __DIR__ . '/controllers/wsfev1-controller.php';
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = preg_replace('#^/arca_client(/index\.php)?#', '', $uri);
$method = $_SERVER['REQUEST_METHOD'];

switch ("$method $uri") {
    case 'POST /wsaa/ta':
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $service = $input['service'] ?? 'wsfe';
        (new WsaaController())->get_TA($service);
        break;

    case 'GET /wsfev1/tipos-doc':
        (new Wsfev1Controller())->get_tipos_doc();
        break;

    case 'GET /wsfev1/tipos-iva':
        (new Wsfev1Controller())->get_tipos_iva();
        break;

    case 'GET /wsfev1/condicion-iva-receptor':
        (new Wsfev1Controller())->get_condicion_iva_receptor();
        break;

    case 'GET /wsfev1/ultimo-comprobante-autorizado':
        $input = [
            'PtoVta' => $_GET['PtoVta'] ?? null,
            'CbteTipo' => $_GET['CbteTipo'] ?? null
        ];
        (new Wsfev1Controller())->get_ultimo_comprobante_autorizado($input);
        break;

    case 'GET /wsfev1/puntos-de-venta':
        (new Wsfev1Controller())->get_puntos_de_venta();
        break;

    case 'POST /wsfev1/solicitar-cae':
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        (new Wsfev1Controller())->solicitar_CAE($input);
    break;


    default:
        http_response_code(404);
        echo json_encode(['error' => 'Ruta no encontrada']);
        break;
}

?>