<?php
/**
 * Firestore Service Class
 * Handles Google Cloud Firestore REST API operations and local fallback persistence.
 */

class FirestoreService {
    private array $config;
    private string $projectId;
    private string $apiKey;
    private string $databaseId;
    private string $ordersCollection;
    private string $fallbackFile;

    public function __construct(?array $config = null) {
        $this->config = $config ?? (require __DIR__ . '/../config/firebase.php');
        $this->projectId = trim($this->config['project_id'] ?? '');
        $this->apiKey = trim($this->config['api_key'] ?? '');
        $this->databaseId = trim($this->config['database_id'] ?? '(default)');
        $this->ordersCollection = $this->config['collections']['orders'] ?? 'orders';
        $this->fallbackFile = $this->config['fallback_file'] ?? (__DIR__ . '/../data/orders.json');
    }

    /**
     * Checks whether real Firebase credentials have been configured
     */
    public function isConfigured(): bool {
        return !empty($this->projectId) 
            && $this->projectId !== 'YOUR_FIREBASE_PROJECT_ID'
            && !empty($this->apiKey) 
            && $this->apiKey !== 'YOUR_FIREBASE_WEB_API_KEY';
    }

    /**
     * Get the active mode ('firestore' or 'local_fallback')
     */
    public function getStorageMode(): string {
        return $this->isConfigured() ? 'firestore' : 'local_fallback';
    }

    /**
     * Save an order to Firestore (or local JSON fallback if not configured)
     * 
     * @param array $orderData
     * @return array [success => bool, id => string, mode => string, message => string]
     */
    public function createOrder(array $orderData): array {
        $orderId = $orderData['order_id'] ?? ('KRIRA-' . strtoupper(bin2hex(random_bytes(4))));
        $orderData['order_id'] = $orderId;
        $orderData['created_at'] = $orderData['created_at'] ?? date('c');

        // If not configured, use local JSON fallback
        if (!$this->isConfigured()) {
            return $this->saveToLocalFallback($orderData);
        }

        // Firestore REST API Endpoint
        $endpoint = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/%s/documents/%s?documentId=%s&key=%s',
            urlencode($this->projectId),
            urlencode($this->databaseId),
            urlencode($this->ordersCollection),
            urlencode($orderId),
            urlencode($this->apiKey)
        );

        $payload = [
            'fields' => $this->phpToFirestoreFields($orderData)
        ];

        $httpResult = $this->executeHttpRequest($endpoint, 'POST', json_encode($payload));
        $httpCode = $httpResult['status'];
        $response = $httpResult['body'];
        $error = $httpResult['error'];

        if ($error || ($httpCode !== 200 && $httpCode !== 201)) {
            // Log Firestore error and gracefully fallback to local file
            error_log("Firestore API Error (HTTP $httpCode): " . ($error ?: $response));
            
            // Fallback to local storage so user order is not lost
            $fallbackResult = $this->saveToLocalFallback($orderData);
            $fallbackResult['fallback_reason'] = "Firestore API returned HTTP $httpCode: " . substr($response, 0, 200);
            return $fallbackResult;
        }

        $decodedResponse = json_decode($response, true);
        return [
            'success'  => true,
            'id'       => $orderId,
            'mode'     => 'firestore',
            'message'  => 'Order saved directly to Google Cloud Firestore database.',
            'response' => $decodedResponse
        ];
    }

    /**
     * Retrieve an order by its ID
     */
    public function getOrder(string $orderId): ?array {
        // First check local fallback
        $localOrders = $this->getLocalOrders();
        if (isset($localOrders[$orderId])) {
            return $localOrders[$orderId];
        }

        // If configured, attempt fetching from Firestore
        if ($this->isConfigured()) {
            $endpoint = sprintf(
                'https://firestore.googleapis.com/v1/projects/%s/databases/%s/documents/%s/%s?key=%s',
                urlencode($this->projectId),
                urlencode($this->databaseId),
                urlencode($this->ordersCollection),
                urlencode($orderId),
                urlencode($this->apiKey)
            );

            $httpResult = $this->executeHttpRequest($endpoint, 'GET');
            if ($httpResult['status'] === 200 && !empty($httpResult['body'])) {
                $doc = json_decode($httpResult['body'], true);
                if (isset($doc['fields'])) {
                    return $this->firestoreFieldsToPhp($doc['fields']);
                }
            }
        }

        return null;
    }

    /**
     * Resilient HTTP Request Helper (cURL with stream_context and system CLI curl fallback)
     */
    private function executeHttpRequest(string $url, string $method = 'GET', ?string $body = null): array {
        // 1. Try PHP cURL extension if available
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            $headers = [
                'Content-Type: application/json',
                'Accept: application/json'
            ];
            $options = [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 10,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_HTTPHEADER     => $headers
            ];

            if ($method === 'POST') {
                $options[CURLOPT_POST] = true;
                $options[CURLOPT_POSTFIELDS] = $body ?? '';
            }

            curl_setopt_array($ch, $options);
            $response = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            return [
                'status' => (int)$status,
                'body'   => $response ?: '',
                'error'  => $error ?: null
            ];
        }

        // 2. Stream context fallback (when https stream wrapper is available)
        if (in_array('https', stream_get_wrappers())) {
            try {
                $httpOptions = [
                    'method'  => $method,
                    'header'  => "Content-Type: application/json\r\nAccept: application/json\r\n",
                    'timeout' => 10,
                    'ignore_errors' => true
                ];

                if ($method === 'POST' && $body !== null) {
                    $httpOptions['content'] = $body;
                }

                $context = stream_context_create(['http' => $httpOptions, 'ssl' => ['verify_peer' => true]]);
                $response = @file_get_contents($url, false, $context);

                $status = 0;
                $headers = function_exists('http_get_last_response_headers') ? (http_get_last_response_headers() ?: []) : ($GLOBALS['http_response_header'] ?? []);
                if (!empty($headers) && is_array($headers)) {
                    if (preg_match('/HTTP\/\S+\s+(\d+)/', $headers[0], $matches)) {
                        $status = (int)$matches[1];
                    }
                }

                return [
                    'status' => $status,
                    'body'   => $response ?: '',
                    'error'  => ($response === false) ? 'Failed via stream context' : null
                ];
            } catch (\Throwable $e) {
                // fall through to system curl
            }
        }

        // 3. System CLI curl fallback (for Windows local dev without ext-curl/openssl)
        if (function_exists('shell_exec')) {
            $tmpFile = null;
            $dataFlag = '';
            if ($method === 'POST' && $body !== null) {
                $tmpFile = tempnam(sys_get_temp_dir(), 'krira_fs_');
                file_put_contents($tmpFile, $body);
                $tmpFileNormalized = str_replace('\\', '/', $tmpFile);
                $dataFlag = '-d @"' . $tmpFileNormalized . '"';
            }

            $cmd = sprintf(
                'curl.exe --max-time 10 -s -w "\n%%{http_code}" -X %s %s -H "Content-Type: application/json" -H "Accept: application/json" %s',
                $method,
                escapeshellarg($url),
                $dataFlag
            );
            $output = @shell_exec($cmd);
            if ($tmpFile && file_exists($tmpFile)) {
                @unlink($tmpFile);
            }

            if ($output) {
                $lines = explode("\n", trim($output));
                $statusCode = (int)end($lines);
                array_pop($lines);
                $respBody = implode("\n", $lines);

                return [
                    'status' => $statusCode,
                    'body'   => $respBody ?: '',
                    'error'  => null
                ];
            }
        }

        return [
            'status' => 0,
            'body'   => '',
            'error'  => 'No usable HTTP client available'
        ];
    }

    /**
     * Local JSON fallback storage implementation
     */
    private function saveToLocalFallback(array $orderData): array {
        $orders = $this->getLocalOrders();
        $orders[$orderData['order_id']] = $orderData;

        $dir = dirname($this->fallbackFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        file_put_contents(
            $this->fallbackFile, 
            json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        return [
            'success' => true,
            'id'      => $orderData['order_id'],
            'mode'    => 'local_fallback',
            'message' => 'Order saved in local fallback storage (data/orders.json). Configure config/firebase.php to sync to live Firestore.'
        ];
    }

    /**
     * Load all orders from local fallback
     */
    public function getLocalOrders(): array {
        if (!file_exists($this->fallbackFile)) {
            return [];
        }
        $content = file_get_contents($this->fallbackFile);
        return json_decode($content, true) ?: [];
    }

    /**
     * Helper: Convert PHP array into Firestore REST typed field format
     */
    private function phpToFirestoreFields(array $data): array {
        $fields = [];
        foreach ($data as $key => $val) {
            $fields[$key] = $this->valueToFirestoreField($val);
        }
        return $fields;
    }

    private function valueToFirestoreField($value): array {
        if (is_null($value)) {
            return ['nullValue' => null];
        }
        if (is_bool($value)) {
            return ['booleanValue' => $value];
        }
        if (is_int($value)) {
            return ['integerValue' => (string)$value];
        }
        if (is_float($value)) {
            return ['doubleValue' => $value];
        }
        if (is_string($value)) {
            return ['stringValue' => $value];
        }
        if (is_array($value)) {
            // Check if associative array or sequential list
            $isAssoc = array_keys($value) !== range(0, count($value) - 1);
            if ($isAssoc) {
                return [
                    'mapValue' => [
                        'fields' => $this->phpToFirestoreFields($value)
                    ]
                ];
            } else {
                $values = [];
                foreach ($value as $item) {
                    $values[] = $this->valueToFirestoreField($item);
                }
                return [
                    'arrayValue' => [
                        'values' => $values
                    ]
                ];
            }
        }
        return ['stringValue' => (string)$value];
    }

    /**
     * Helper: Convert Firestore REST response fields back to plain PHP array
     */
    private function firestoreFieldsToPhp(array $fields): array {
        $result = [];
        foreach ($fields as $key => $typeVal) {
            $result[$key] = $this->firestoreFieldToPhp($typeVal);
        }
        return $result;
    }

    private function firestoreFieldToPhp(array $typeVal) {
        if (isset($typeVal['stringValue'])) return $typeVal['stringValue'];
        if (isset($typeVal['integerValue'])) return (int)$typeVal['integerValue'];
        if (isset($typeVal['doubleValue'])) return (float)$typeVal['doubleValue'];
        if (isset($typeVal['booleanValue'])) return (bool)$typeVal['booleanValue'];
        if (isset($typeVal['nullValue'])) return null;
        if (isset($typeVal['timestampValue'])) return $typeVal['timestampValue'];
        if (isset($typeVal['mapValue']['fields'])) {
            return $this->firestoreFieldsToPhp($typeVal['mapValue']['fields']);
        }
        if (isset($typeVal['arrayValue']['values'])) {
            $list = [];
            foreach ($typeVal['arrayValue']['values'] as $v) {
                $list[] = $this->firestoreFieldToPhp($v);
            }
            return $list;
        }
        return null;
    }
}

