<?php include "db.php"; ?>
<?php include "header.php"; ?>

<?php
$id = $_GET['id'];
$student = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $student_no = $_POST['student_no'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $grade = $_POST['grade'];

    $conn->query("UPDATE students SET 
        student_no='$student_no',
        name='$name',
        course='$course',
        grade='$grade'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<h3>Edit Student</h3>
<form method="POST">
    <div class="mb-3">
        <label>Student Number</label>
        <input type="text" name="student_no" class="form-control" value="<?php echo $student['student_no']; ?>">
    </div>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo $student['name']; ?>">
    </div>

    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" class="form-control" value="<?php echo $student['course']; ?>">
    </div>

    <div class="mb-3">
        <label>Grade</label>
        <input type="number" step="0.01" name="grade" class="form-control" value="<?php echo $student['grade']; ?>">
    </div>

    <button class="btn btn-success" name="update">Update</button>
</form>

<?php include "footer.php"; ?>