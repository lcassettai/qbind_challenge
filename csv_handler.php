<?php
$current_page = 'csv';
include 'layout/header.php';
?>

<header>
    <h1>Italian VAT Numbers Checker</h1>
</header>

<!-- Process CSV -->
<section>
    <form action="process_upload.php" method="post" enctype="multipart/form-data">
        <h3>Bulk VAT number Check</h3>
        <label for="file">Select CSV File:</label>
        <input type="file" id="file" name="csv_file" required>
        <input type="submit" value="Upload">
    </form>
</section>


<?php include 'layout/footer.php'; ?>