<?php
/* =====================================================================
   search.php - Personal Expenditures wildcard search
   STTGK3013 | Muhammad Azfar Muiz Bin Ahmad Mahdzir

   - Accepts POST only. The keyword arrives as FormData and is read with $_POST.
   - Connects to MySQL with PHP PDO.
   - Runs a prepared SELECT using LIKE on the VARCHAR column `description`,
     binding the keyword with % on both sides (e.g. %coff%).
   - Returns the matching records as JSON.
   ===================================================================== */

// Allow the Ionic app (running in the Android WebView or a browser) to call this file
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

// Browser pre-flight check
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Only POST is allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only POST requests are allowed.']);
    exit;
}

// ---- Database settings (XAMPP default: user root, no password) ----
$host     = 'localhost';
$dbname   = 'expenditures_db';
$username = 'root';
$password = '';

// ---- Read the keyword sent as FormData ----
$keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';

if ($keyword === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter a keyword.']);
    exit;
}

try {
    // ---- Connect with PDO ----
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]
    );

    // ---- Prepared SELECT with LIKE on one VARCHAR field ----
    $sql = 'SELECT expense_id, expense_date, description, category, amount, payment_method
            FROM expenses
            WHERE description LIKE :keyword
            ORDER BY expense_date ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':keyword', '%' . $keyword . '%', PDO::PARAM_STR);   // %keyword%
    $stmt->execute();
    $records = $stmt->fetchAll();

    // ---- Return JSON ----
    echo json_encode([
        'success' => true,
        'keyword' => $keyword,
        'count'   => count($records),
        'records' => $records
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error. Check that expenditures_db is imported and MySQL is running.'
    ]);
}
