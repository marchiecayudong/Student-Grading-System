<?php include "db.php"; ?>
<?php include "header.php"; ?>

<?php
if (isset($_POST['save'])) {
    $student_no = $_POST['student_no'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $grade = $_POST['grade'];

    $conn->query("INSERT INTO students (student_no, name, course, grade) 
                  VALUES ('$student_no', '$name', '$course', '$grade')");

    header("Location: index.php");
}
?>

<h3>Add Student</h3>
<form method="POST">
    <div class="mb-3">
        <label>Student Number</label>
        <input type="text" name="student_no" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Grade</label>
        <input type="number" step="0.01" name="grade" class="form-control" required>
    </div>

    <button class="btn btn-success" name="save">Save</button>
</form>

<?php include "footer.php"; ?>