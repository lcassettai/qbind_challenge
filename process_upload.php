<?php
require_once 'VatValidator.php';
require_once 'db/Database.php';

$current_page = 'csv';
$allowedExtensions = ['csv'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $fileTmp = $_FILES['csv_file']['tmp_name'];

    try {
        if ($_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Error al subir el archivo: ' . $_FILES['csv_file']['error']);
        }

        $fileTmp = $_FILES['csv_file']['tmp_name'];
        $fileName = $_FILES['csv_file']['name'];
        $fileSize = $_FILES['csv_file']['size'];

        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $allowedExtensions)) {
            throw new Exception('Invalid file type. Only CSV files are allowed.');
        }

        if (!file_exists($fileTmp) || !is_readable($fileTmp)) {
            throw new Exception('Cannot read uploaded file.');
        }

        if (($handle = fopen($fileTmp, 'r')) !== false) {
            // Avoid processing the header
            fgetcsv($handle);

            $pdo = Database::connect();

            // Process each line
            while (($line = fgetcsv($handle)) !== false) {
                $vat = trim($line[1]);
                $result = VatValidator::validate($vat);

                // Store result in DB
                $stmt = $pdo->prepare("INSERT INTO vat_numbers (original, status, corrected, error) VALUES (?, ?, ?, ?)");
                $stmt->execute([$result['original'], $result['status'], $result['corrected'], $result['error']]);
            }
            fclose($handle);
        }
    } catch (Exception $e) {
        $error = "Error processing file: " . $e->getMessage();
    }

    if (empty($error)) {
        header('Location: results.php?success=1');
        exit();
    }
}
?>

<?php include 'layout/header.php'; ?>

<?php if (!empty($error)): ?>
    <div class="error-message">
        <p><?= $error ?></p>
    </div>
    <button class="back-button"><a href="csv_handler.php">Back</a></button>
<?php endif; ?>

<?php include 'layout/footer.php'; ?>