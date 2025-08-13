 <?php
require_once __DIR__ . '/../config/jwt.php';
require_once __DIR__ . '/../config/database.php';
use Firebase\JWT\JWT;

header("Content-Type: application/json");
$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['email']) || empty($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Email and password required']);
    exit;
}

// Registration logic here
$hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

// Generate JWT token after successful registration
$payload = [
    'iss' => 'yourdomain.com',
    'sub' => $user_id,
    'iat' => time(),
    'exp' => time() + 3600
];

$jwt = JWT::encode($payload, JWT_SECRET, JWT_ALGORITHM);
echo json_encode(['token' => $jwt]);
