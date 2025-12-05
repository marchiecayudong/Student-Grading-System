<?php include "db.php"; ?>
<?php include "header.php"; ?>

<?php
$total = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];
$avg = $conn->query("SELECT AVG(grade) AS avg_grade FROM students")->fetch_assoc()['avg_grade'];
$avg = number_format($avg, 2);
$pass = $conn->query("SELECT COUNT(*) AS pass FROM students WHERE grade >= 75")->fetch_assoc()['pass'];

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM students WHERE 
        name LIKE '%$search%' OR 
        student_no LIKE '%$search%' OR
        course LIKE '%$search%' 
        ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM students ORDER BY id ASC";
}
$result = $conn->query($sql);
?>

<div class="row text-center mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h3><?php echo $total; ?></h3>
            <p>Total Students</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h3><?php echo $avg; ?></h3>
            <p>Average Grade</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h3><?php echo $pass; ?></h3>
            <p>Passing Students (≥ 75)</p>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="w-50">
        <input type="text" class="form-control" name="search" placeholder="Search..." value="<?php echo $search; ?>">
    </form>

    <div>
        <a href="add.php" class="btn btn-success">+ Add Student</a>
        <a href="export.php" class="btn btn-outline-success">Export CSV</a>
        <a href="import.php" class="btn btn-outline-success">Import CSV</a>
    </div>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-success">
            <tr>
                <th>#</th>
                <th>Student No.</th>
                <th>Name</th>
                <th>Course</th>
                <th>Grade</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            while($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><span class="badge bg-secondary"><?php echo $row['student_no']; ?></span></td>
                <td><?php echo $row['name']; ?></td>
                <td><span class="badge bg-light text-success border"><?php echo $row['course']; ?></span></td>
                <td><strong><?php echo $row['grade']; ?></strong></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success">✏ Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger">🗑 Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "footer.php"; ?>
