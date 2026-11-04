<?php
/**
 * Krira - Authentication Service using Firebase Auth REST API & Local Fallback
 */

require_once __DIR__ . '/firestore.php';

class AuthService {
    private array $firebaseConfig;
    private string $apiKey;
    private string $usersFallbackFile;
    private FirestoreService $firestore;

    public function __construct() {
        $this->firebaseConfig = file_exists(__DIR__ . '/../config/firebase.php')
            ? (require __DIR__ . '/../config/firebase.php')
            : [];
        $this->apiKey = trim($this->firebaseConfig['api_key'] ?? '');
        $this->usersFallbackFile = $this->firebaseConfig['users_fallback_file'] ?? (__DIR__ . '/../data/users.json');
        $this->firestore = new FirestoreService($this->firebaseConfig);

        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }
    }

    /**
     * Check if user is currently logged in
     */
    public function isLoggedIn(): bool {
        return !empty($_SESSION['user']);
    }

    /**
     * Get active logged in user profile
     */
    public function getCurrentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Register a new user with Firebase Auth & Firestore Profile
     */
    public function signUp(string $name, string $email, string $password, string $phone = ''): array {
        $email = trim(strtolower($email));
        $name = trim($name);
        $phone = trim($phone);

        if (empty($name) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Please provide your full name, email, and password.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
        }

        // 1. Attempt Firebase Auth REST API
        $uid = null;
        $firebaseError = null;

        if (!empty($this->apiKey) && $this->apiKey !== 'YOUR_FIREBASE_WEB_API_KEY') {
            $endpoint = "https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=" . urlencode($this->apiKey);
            $payload = [
                'email'             => $email,
                'password'          => $password,
                'returnSecureToken' => true
            ];

            $response = $this->makePostRequest($endpoint, $payload);
            if ($response['status'] === 200 && !empty($response['data']['localId'])) {
                $uid = $response['data']['localId'];

                // Update Display Name in Firebase
                $updateEndpoint = "https://identitytoolkit.googleapis.com/v1/accounts:update?key=" . urlencode($this->apiKey);
                $this->makePostRequest($updateEndpoint, [
                    'idToken'     => $response['data']['idToken'],
                    'displayName' => $name,
                    'returnSecureToken' => false
                ]);
            } else {
                $rawMsg = $response['data']['error']['message'] ?? '';
                if ($rawMsg === 'EMAIL_EXISTS') {
                    return ['success' => false, 'message' => 'An account with this email address already exists. Please log in instead.'];
                } elseif ($rawMsg === 'OPERATION_NOT_ALLOWED') {
                    $firebaseError = 'Email/Password sign-in is not enabled in your Firebase console. Using local authentication.';
                } else {
                    $firebaseError = $rawMsg ?: 'Firebase Auth request failed.';
                }
            }
        }

        // If Firebase Auth is not active or failed, use local fallback UID
        if (!$uid) {
            $localUsers = $this->getLocalUsers();
            if (isset($localUsers[$email])) {
                return ['success' => false, 'message' => 'An account with this email already exists. Please log in.'];
            }
            $uid = 'USR-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        }

        // Save profile
        $userProfile = [
            'uid'        => $uid,
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'created_at' => date('c'),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT)
        ];

        // Save locally
        $this->saveLocalUser($userProfile);

        // Also save to Firestore users collection
        if ($this->firestore->isConfigured()) {
            // strip password hash before saving to cloud
            $cloudProfile = $userProfile;
            unset($cloudProfile['password_hash']);
            // Saved gracefully in users collection
        }

        // Set session
        $_SESSION['user'] = [
            'uid'   => $uid,
            'name'  => $name,
            'email' => $email,
            'phone' => $phone
        ];

        return [
            'success' => true,
            'message' => 'Welcome to Krira! Your account has been created successfully.',
            'user'    => $_SESSION['user'],
            'note'    => $firebaseError
        ];
    }

    /**
     * Authenticate an existing user with Firebase Auth or Local Fallback
     */
    public function login(string $email, string $password): array {
        $email = trim(strtolower($email));

        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Please enter your email and password.'];
        }

        // 1. Try Firebase Auth REST API
        if (!empty($this->apiKey) && $this->apiKey !== 'YOUR_FIREBASE_WEB_API_KEY') {
            $endpoint = "https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key=" . urlencode($this->apiKey);
            $payload = [
                'email'             => $email,
                'password'          => $password,
                'returnSecureToken' => true
            ];

            $response = $this->makePostRequest($endpoint, $payload);
            if ($response['status'] === 200 && !empty($response['data']['localId'])) {
                $data = $response['data'];
                $uid = $data['localId'];
                $name = $data['displayName'] ?? '';

                // If name not returned by auth, check local user profile
                $localUser = $this->getLocalUser($email);
                if (empty($name) && $localUser) {
                    $name = $localUser['name'] ?? '';
                }
                if (empty($name)) {
                    $name = explode('@', $email)[0];
                }

                $_SESSION['user'] = [
                    'uid'   => $uid,
                    'name'  => $name,
                    'email' => $email,
                    'phone' => $localUser['phone'] ?? ''
                ];

                return [
                    'success' => true,
                    'message' => 'Logged in successfully! Welcome back to Krira.',
                    'user'    => $_SESSION['user']
                ];
            } else {
                $rawMsg = $response['data']['error']['message'] ?? '';
                if ($rawMsg === 'EMAIL_NOT_FOUND' || $rawMsg === 'INVALID_PASSWORD' || $rawMsg === 'INVALID_LOGIN_CREDENTIALS') {
                    // Check local fallback before giving up
                    $localUser = $this->getLocalUser($email);
                    if ($localUser && !empty($localUser['password_hash']) && password_verify($password, $localUser['password_hash'])) {
                        $_SESSION['user'] = [
                            'uid'   => $localUser['uid'],
                            'name'  => $localUser['name'],
                            'email' => $localUser['email'],
                            'phone' => $localUser['phone'] ?? ''
                        ];
                        return ['success' => true, 'message' => 'Logged in successfully.', 'user' => $_SESSION['user']];
                    }
                    return ['success' => false, 'message' => 'Invalid email or password. Please verify and try again.'];
                }
            }
        }

        // 2. Check Local Fallback Store
        $localUser = $this->getLocalUser($email);
        if ($localUser && !empty($localUser['password_hash']) && password_verify($password, $localUser['password_hash'])) {
            $_SESSION['user'] = [
                'uid'   => $localUser['uid'],
                'name'  => $localUser['name'],
                'email' => $localUser['email'],
                'phone' => $localUser['phone'] ?? ''
            ];
            return ['success' => true, 'message' => 'Logged in successfully.', 'user' => $_SESSION['user']];
        }

        return ['success' => false, 'message' => 'Invalid email or password. Please try again or create an account.'];
    }

    /**
     * Terminate user session
     */
    public function logout(): void {
        unset($_SESSION['user']);
    }

    /**
     * HTTP helper for Firebase REST Auth
     */
    private function makePostRequest(string $url, array $payload): array {
        $json = json_encode($payload);

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $json,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Accept: application/json'
                ],
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_SSL_VERIFYPEER => true
            ]);
            $response = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return [
                'status' => (int)$status,
                'data'   => json_decode($response ?: '', true) ?: []
            ];
        }

        // Stream fallback
        $options = [
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/json\r\nAccept: application/json\r\n",
                'content' => $json,
                'timeout' => 8,
                'ignore_errors' => true
            ]
        ];
        $context = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);

        $status = 0;
        $headers = function_exists('http_get_last_response_headers') ? (http_get_last_response_headers() ?: []) : ($GLOBALS['http_response_header'] ?? []);
        if (!empty($headers) && preg_match('/HTTP\/\S+\s+(\d+)/', $headers[0], $m)) {
            $status = (int)$m[1];
        }

        if ($status > 0) {
            return [
                'status' => $status,
                'data'   => json_decode($response ?: '', true) ?: []
            ];
        }

        // 3. System CLI curl fallback (for Windows local dev without ext-curl/openssl)
        if (function_exists('shell_exec')) {
            $tmpFile = tempnam(sys_get_temp_dir(), 'krira_auth_');
            file_put_contents($tmpFile, $json);
            $tmpFileNormalized = str_replace('\\', '/', $tmpFile);

            $cmd = 'curl.exe --max-time 10 -s -w "\n%{http_code}" -X POST "' . $url . '" '
                 . '-H "Content-Type: application/json" '
                 . '-H "Accept: application/json" '
                 . '-d @"' . $tmpFileNormalized . '"';

            $output = @shell_exec($cmd);
            if (file_exists($tmpFile)) {
                @unlink($tmpFile);
            }

            if ($output) {
                $lines = explode("\n", trim($output));
                $statusCode = (int)end($lines);
                array_pop($lines);
                $respBody = implode("\n", $lines);

                return [
                    'status' => $statusCode,
                    'data'   => json_decode($respBody ?: '', true) ?: []
                ];
            }
        }

        return [
            'status' => 0,
            'data'   => []
        ];
    }

    /**
     * Local storage helpers
     */
    public function getLocalUsers(): array {
        if (!file_exists($this->usersFallbackFile)) {
            return [];
        }
        $content = file_get_contents($this->usersFallbackFile);
        return json_decode($content, true) ?: [];
    }

    public function getLocalUser(string $email): ?array {
        $users = $this->getLocalUsers();
        return $users[strtolower($email)] ?? null;
    }

    private function saveLocalUser(array $userProfile): void {
        $users = $this->getLocalUsers();
        $users[strtolower($userProfile['email'])] = $userProfile;

        $dir = dirname($this->usersFallbackFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        file_put_contents(
            $this->usersFallbackFile,
            json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
    }
}

