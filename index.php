<?php
require_once 'VatValidator.php';
$vatNumber = null;
$resultMessage = null;
$current_page = 'home';

// Handle form submission for single VAT check
if (isset($_POST['vat_number']) && !empty($_POST['vat_number'])) {
    $vatNumber = $_POST['vat_number'];
    $validationResult = VatValidator::validate($vatNumber);
    if ($validationResult['status'] === VatValidator::STATUS_VALID) {
        $resultMessage = "<span class='valid'>✅ $vatNumber is a valid VAT number.</span>";
    } elseif ($validationResult['status'] === VatValidator::STATUS_CORRECTED) {
        $resultMessage = "<span class='corrected'>🔧 $vatNumber VAT number was corrected to: {$validationResult['corrected']}</span>";
    } else {
        $resultMessage = "<div class='invalid'>❌ $vatNumber is an invalid VAT number.

        <p>{$validationResult['error']}</p>
        </div>";
    }
}
?>

<?php include 'layout/header.php'; ?>

<header>
    <h1>Italian VAT Numbers Checker</h1>
</header>
<!-- Single VAT Check -->
<section>
    <form action="" method="post" enctype="multipart/form-data">
        <h3>Single VAT number Check</h3>
        <div class="result-message">
            <?php if ($resultMessage): ?>
                <p><?= $resultMessage; ?></p>
            <?php endif; ?>
        </div>
        <label for="vat_number">Vat number</label>
        <input type="text" id="vat_number" name="vat_number" placeholder="" required>
        <input type="submit" value="Check">
    </form>
</section>

<?php include 'layout/footer.php'; ?>