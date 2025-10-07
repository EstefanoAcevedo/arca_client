<?php

require_once __DIR__ . '/../services/wsfev1-service.php';

class Wsfev1Controller {

    private Wsfev1Service $wsfev1;

    public function __construct() {
        $this->wsfev1 = new Wsfev1Service();
    }

    /**
     * 
    */ 
    public function get_tipos_doc() {
        try {
            $data = $this->wsfev1->get_tipos_doc();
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

    public function get_tipos_iva() {
        try {
            $data = $this->wsfev1->get_tipos_iva();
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

    public function get_condicion_iva_receptor() {
        try {
            $data = $this->wsfev1->get_condicion_iva_receptor();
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

    public function get_ultimo_comprobante_autorizado($request) {
        try {
            $data = $this->wsfev1->get_ultimo_comprobante_autorizado($request);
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

    public function get_puntos_de_venta() {
        try {
            $data = $this->wsfev1->get_puntos_de_venta();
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

    public function solicitar_CAE($request) {
        try {
            $data = $this->wsfev1->solicitar_CAE($request);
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