<?php


class Wsfev1Service {
    private string $wsdl;
    /* Auth */
        private string $Token;
        private string $Sign;
        private string $Cuit; // long
    /* Auth ENDS */

    public function __construct() {
        $this->wsdl = __DIR__ . "/wsfev1-homo.wsdl";   # Homologación

        $TA_file = __DIR__ . '/TA.json';
        if (file_exists($TA_file)) {
            $jsonData = file_get_contents($TA_file);
            $TA_data = json_decode($jsonData, true);
        } else {
            exit("El archivo TA.json no existe");
        }

        $this->Token = $TA_data['credentials']['token'];
        $this->Sign = $TA_data['credentials']['sign'];
        $this->Cuit = $_ENV['CUIT'];
    }

    public function get_tipos_doc() {
        try {
            $client = new SoapClient($this->wsdl, [
                'soap_version' => SOAP_1_1,
                'trace' => 1,                 
                'exceptions' => true
            ]);
            $params = [
                'Auth' => [
                    'Token' => $this->Token,
                    'Sign'  => $this->Sign,
                    'Cuit'  => $this->Cuit
                ]
            ];
            $response = $client->FEParamGetTiposDoc($params);
            return $response;
        } catch (SoapFault $fault) {
            echo "Error SOAP: {$fault->faultcode} - {$fault->faultstring}\n";
            return null;
        }
    }

    public function get_tipos_iva() {
        try {
            $client = new SoapClient($this->wsdl, [
                'soap_version' => SOAP_1_1,
                'trace' => 1,                 
                'exceptions' => true
            ]);
            $params = [
                'Auth' => [
                    'Token' => $this->Token,
                    'Sign'  => $this->Sign,
                    'Cuit'  => $this->Cuit
                ]
            ];
            $response = $client->FEParamGetTiposIva($params);
            return $response;
        } catch (SoapFault $fault) {
            echo "Error SOAP: {$fault->faultcode} - {$fault->faultstring}\n";
            return null;
        }
    }

    public function get_condicion_iva_receptor() {
        try {
            $client = new SoapClient($this->wsdl, [
                'soap_version' => SOAP_1_1,
                'trace' => 1,                 
                'exceptions' => true
            ]);
            $params = [
                'Auth' => [
                    'Token' => $this->Token,
                    'Sign'  => $this->Sign,
                    'Cuit'  => $this->Cuit
                ]
            ];
            $response = $client->FEParamGetCondicionIvaReceptor($params);
            return $response;
        } catch (SoapFault $fault) {
            echo "Error SOAP: {$fault->faultcode} - {$fault->faultstring}\n";
            return null;
        }
    }

    public function get_ultimo_comprobante_autorizado($request) {
        try {
            $client = new SoapClient($this->wsdl, [
                'soap_version' => SOAP_1_1,
                'trace' => 1,                 
                'exceptions' => true
            ]);
            $params = [
                'Auth' => [
                    'Token' => $this->Token,
                    'Sign'  => $this->Sign,
                    'Cuit'  => $this->Cuit
                ],
                'PtoVta' => $request['PtoVta'],
                'CbteTipo' => $request['CbteTipo']
            ];
            $response = $client->FECompUltimoAutorizado($params);
            return $response;
        } catch (SoapFault $fault) {
            echo "Error SOAP: {$fault->faultcode} - {$fault->faultstring}\n";
            return null;
        }
    }

    public function get_puntos_de_venta() {
        try {
            $client = new SoapClient($this->wsdl, [
                'soap_version' => SOAP_1_1,
                'trace' => 1,                 
                'exceptions' => true
            ]);
            $params = [
                'Auth' => [
                    'Token' => $this->Token,
                    'Sign'  => $this->Sign,
                    'Cuit'  => $this->Cuit
                ]
            ];
            $response = $client->FEParamGetPtosVenta($params);
            return $response;
        } catch (SoapFault $fault) {
            echo "Error SOAP: {$fault->faultcode} - {$fault->faultstring}\n";
            return null;
        }
    }

    public function solicitar_CAE($request) {
        try {
            $client = new SoapClient($this->wsdl, [
                'soap_version' => SOAP_1_1,
                'trace' => 1,                 
                'exceptions' => true
            ]);
            $params = [
                'Auth' => [
                    'Token' => $this->Token,
                    'Sign'  => $this->Sign,
                    'Cuit'  => $this->Cuit
                ],
                'FeCAEReq' => [
                    'FeCabReq' => [
                        'CantReg' => $request['CantReg'],
                        'PtoVta' => $request['PtoVta'],
                        'CbteTipo' => $request['CbteTipo']
                    ],
                    'FeDetReq' => [
                        'FECAEDetRequest' => [
                            'Concepto' => $request['Concepto'],
                            'DocTipo' => $request['DocTipo'],
                            'DocNro' => $request['DocNro'],
                            'CbteDesde' => $request['CbteDesde'],
                            'CbteHasta' => $request['CbteHasta'],
                            'CbteFch' => date('Ymd', strtotime($request['CbteFch'])),
                            'ImpTotal' => $request['ImpTotal'],
                            'ImpTotConc' => $request['ImpTotConc'],
                            'ImpNeto' => $request['ImpNeto'],
                            'ImpOpEx' => $request['ImpOpEx'],
                            'ImpTrib' => $request['ImpTrib'],
                            'ImpIVA' => $request['ImpIVA'],
                            'MonId' => $request['MonId'],
                            'MonCotiz' => $request['MonCotiz'],
                            'CondicionIVAReceptorId' => $request['CondicionIVAReceptorId'],
                        ]
                    ]
                ]
            ];
            if (in_array($request['CbteTipo'], ['001','006'])) {
                $params['FeCAEReq']['FeDetReq']['FECAEDetRequest']['Iva'] = [
                    'AlicIva' => array_map(function ($iva) {
                        return [
                            'Id'      => $iva['Id'],
                            'BaseImp' => $iva['BaseImp'],
                            'Importe' => $iva['Importe']
                        ];
                    }, $request['Iva'])
                ];
            }
            $response = $client->FECAESolicitar($params);
            return $response;
        } catch (SoapFault $fault) {
            throw new Exception("Error al invocar FECAESolicitar: " . $fault->getMessage());
        }
    }

}

?>