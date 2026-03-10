<?php include('view/header.php'); ?>
<h2>Update Assignment</h2>
<form action="." method="post">
    <input type="hidden" name="action" value="update_assignment">
    <input type="hidden" name="assignment_id" value="<?= $assignment['ID']; ?>">

    <label>Description:</label>
    <input type="text" name="description" value="<?= $assignment['Description']; ?>" required>

    <label>Course:</label>
    <select name="course_id">
        <?php foreach ($courses as $course) : ?>
            <option value="<?= $course['CourseID']; ?>" 
                <?= ($course['CourseID'] == $assignment['CourseID']) ? 'selected' : ''; ?>>
                <?= $course['CourseName']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Save Changes</button>
</form>
<?php include('view/footer.php'); ?>