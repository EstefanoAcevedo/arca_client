<?php

require_once __DIR__ . '/../services/wsaa-service.php';

class WsaaController {

    private WsaaService $wsaa;

    public function __construct() {
        $this->wsaa = new WsaaService();
    }

    /**
     * Función: Llama al método get_TA() de WsaaService
     */
    public function get_TA(string $service): void {
        header('Content-Type: application/json');
        try {
            $data = $this->wsaa->get_TA($service);
            echo json_encode([
                'status' => 'ok',
                'data' => $data
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

}

?>