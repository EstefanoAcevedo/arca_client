<?php

class WsaaService {
    private string $wsdl;
    private string $cert;
    private string $privateKey;
    private string $url;
    private string $taFile;

    public function __construct() {
        $this->wsdl = __DIR__ . "/wsaa-homo.wsdl";   # Homologación
        $this->cert = $_ENV['WSAA_CERT_PATH'];
        $this->privateKey = $_ENV['WSAA_KEY_PATH'];
        $this->url = "https://wsaahomo.afip.gov.ar/ws/services/LoginCms";   # Homologación
        # $this->url = "https://wsaa.afip.gov.ar/ws/services/LoginCms";     # Producción
        $this->taFile = __DIR__ . "/TA.json";
        
        $this->check_files();
    }

    /**
     * Función: retorna el TA actual o genera y almacena uno nuevo si está vencido o no existe
     * Input: string identificador del servicio para el cual se quiere obtener un TA
     * Output: TA.json
     */
    public function get_TA(string $service): array {
        $ta = $this->load_TA();
        if ($ta && !$this->is_TA_expired($ta)) {
            return $ta;
        } else {
            $this->create_TRA($service);
            $cms = $this->sign_TRA();
            $taXml = $this->call_WSAA($cms);
            $xml = simplexml_load_string($taXml);
            if (!$xml) {
                throw new Exception("Respuesta del WSAA no es XML válido");
            } else {
                $this->save_TA($xml);
                return $this->load_TA();
            }
        }
    }

    /**
     * Verifica la existencia de los archivos clave
     * Output: error en caso de ausencia de un determinado archivo
     */
    private function check_files(): void {
        if (!file_exists($this->wsdl)) {
            throw new Exception("No se encuentra el archivo WSDL: {$this->wsdl}");
        }
        if (!file_exists($this->cert)) {
            throw new Exception("No se encuentra el certificado: {$this->cert}");
        }
        if (!file_exists($this->privateKey)) {
            throw new Exception("No se encuentra la clave privada: {$this->privateKey}");
        }
    }

    /**
     * Carga el TA almacenado
     * Output: TA.json almacenado
     */
    private function load_TA(): ?array {
        if (!file_exists($this->taFile)) {
            return null;
        } else {
            $data = file_get_contents($this->taFile);
            return json_decode($data, true);
        }
    }

    /**
     * Almacena el TA
     */
    private function save_TA(SimpleXMLElement $xml): void {
        $taArray = json_decode(json_encode($xml), true);
        file_put_contents($this->taFile, json_encode($taArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Comprueba si el TA está vencido
     */
    private function is_TA_expired(array $ta): bool {
        if (!isset($ta['header']['expirationTime'])) {
            return true;
        } else {
            $expTime = strtotime($ta['header']['expirationTime']);
            return $expTime <= time();
        }
    }

    /**
     * Author: Gerardo Fisanotti - DvSHyS/DiOPIN/AFIP - 13-apr-07
     * Función: crea el archivo TRA (Ticket de Requerimiento de Acceso)
     * Input: string identificador del servicio para el cual se quiere obtener el TA (Ticket de Acceso)
     * Output: TRA.XML
     */
    private function create_TRA(string $service): void {
        $tra = new SimpleXMLElement('<loginTicketRequest version="1.0"></loginTicketRequest>');
        $header = $tra->addChild('header');
        $header->addChild('uniqueId', time());
        $header->addChild('generationTime', gmdate('c', time() - 60));
        $header->addChild('expirationTime', gmdate('c', time() + 60 * 60));
        $tra->addChild('service', $service);
        $tra->asXML('TRA.xml');
    }

    /**
     * Author: Gerardo Fisanotti - DvSHyS/DiOPIN/AFIP - 13-apr-07
     * Función: firma (PKCS#7) el TRA con openssl, cert y privatekey
     * Output: cms requerido por WSAA
     */
    private function sign_TRA(): string {
        $tmpFile = tempnam(sys_get_temp_dir(), 'TRA_');
        $status = openssl_pkcs7_sign(
            'TRA.xml',
            $tmpFile,
            "file://{$this->cert}",
            ["file://{$this->privateKey}", ""],
            [],
            !PKCS7_DETACHED
        );
        if (!$status) {
            throw new Exception("Error generando la firma PKCS#7");
        } else {
            $signedData = file_get_contents($tmpFile);
            unlink($tmpFile);
            $parts = explode("\n\n", $signedData, 2);
            return trim($parts[1]);
        }
    }

    /**
     * Author: Gerardo Fisanotti - DvSHyS/DiOPIN/AFIP - 13-apr-07
     * Función: llama al servicio WSAA loginCms para obtener un TA
     * Input: cms requerido por WSAA
     * Output: TA.xml
     */
    private function call_WSAA(string $cms): string {
        $client = new SoapClient($this->wsdl, [
            'soap_version' => SOAP_1_2,
            'location'     => $this->url,
            'trace'        => 1,
            'exceptions'   => true
        ]);
        try {
            $results = $client->loginCms(['in0' => $cms]);
        } catch (SoapFault $fault) {
            throw new Exception("Error al invocar WSAA: " . $fault->getMessage());
        }
        return $results->loginCmsReturn;
    }
}