<?php include "db.php"; ?>
<?php include "header.php"; ?>

<?php
if (isset($_POST['import'])) {
    $file = $_FILES['csv']['tmp_name'];

    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle); 
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $conn->query("INSERT INTO students (student_no, name, course, grade)
                          VALUES ('$data[0]', '$data[1]', '$data[2]', '$data[3]')");
        }
        fclose($handle);
        header("Location: index.php");
    }
}
?>

<h3>Import CSV</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="csv" class="form-control mb-3" required>
    <button class="btn btn-success" name="import">Import</button>
</form>

<?php include "footer.php"; ?>