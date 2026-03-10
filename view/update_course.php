<?php include('view/header.php'); ?>
<h2>Update Course</h2>
<form action="." method="post">
    <input type="hidden" name="action" value="update_course">
    <input type="hidden" name="course_id" value="<?= $course_id; ?>">

    <label>Course Name:</label>
    <input type="text" name="course_name" value="<?= $course_name; ?>" required>

    <button type="submit">Update Course Name</button>
</form>
<?php include('view/footer.php'); ?>