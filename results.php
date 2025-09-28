<?php
require_once 'db/Database.php';
require_once 'VatValidator.php';

$current_page = 'results';
$pdo = Database::connect();

$valid = [];
$corrected = [];
$invalid = [];
$error = '';

// Handle filtering by status
try {
    $statusFilter = $_GET['status'] ?? null;
    if ($statusFilter && in_array($statusFilter, ['VALID', 'CORRECTED', 'INVALID'])) {
        $query = $pdo->prepare("SELECT original, status, corrected, error FROM vat_numbers WHERE status = ?");
        $query->execute([$statusFilter]);
    } else {
        $query = $pdo->query("SELECT original, status, corrected, error FROM vat_numbers");
    }
    $results = $query->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        switch ($row['status']) {
            case VatValidator::STATUS_VALID:
                $valid[] = $row;
                break;
            case VatValidator::STATUS_CORRECTED:
                $corrected[] = $row;
                break;
            case VatValidator::STATUS_INVALID:
                $invalid[] = $row;
                break;
        }
    }
} catch (Exception $e) {
    $error = "Error fetching results: " . $e->getMessage();
}
?>

<?php include 'layout/header.php'; ?>

<br><br>

<?php if (!empty($error)): ?>
    <div class="error-message">
        <p><?= $error ?></p>
    </div>
<?php else: ?>
    <div class="summary-section">
        <div class="summary-valid">
            <h3>Valid</h3>
            <?= count($valid) ?>
        </div>
        <div class="summary-corrected">
            <h3>Corrected</h3>
            <?= count($corrected) ?>
        </div>
        <div class="summary-invalid">
            <h3>Invalid</h3>
            <?= count($invalid) ?>
        </div>
    </div>

    <div class="results-table">
        <h2>Results</h2>
        <label for="status-filter">Filter by Status:</label>
        <a href="results.php">All</a> |
        <a href="results.php?status=VALID">Valid</a> |
        <a href="results.php?status=CORRECTED">Corrected</a> |
        <a href="results.php?status=INVALID">Invalid</a>
        <br><br>
        <table>
            <thead>
                <tr>
                    <th>Original</th>
                    <th>Status</th>
                    <th>Corrected</th>
                    <th>Error</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['original']) ?></td>
                        <td><span class="row-<?= strtolower($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span>
                        </td>
                        <td><?php echo $row['corrected'] ? htmlspecialchars($row['corrected']) : '-'; ?></td>
                        <td><?php echo $row['error'] ? htmlspecialchars($row['error']) : '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php include 'layout/footer.php'; ?>