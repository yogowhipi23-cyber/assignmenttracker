<?php include('view/header.php'); ?>

<section id="list" class="list">
    <header class="list__row list__header">
        <h1>Assignments</h1>
        <form action="." method="get" id="list__header_select" class="list__header_select">
            <input type="hidden" name="action" value="list_assignments">
            <select name="course_id" required>
                <option value="0">View All</option>
                <?php foreach ($courses as $course) : ?>
                    <option value="<?= $course['CourseID'] ?>" <?= $course_id == $course['CourseID'] ? 'selected' : '' ?>>
                        <?= $course['CourseName'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="add-button bold">Go</button>
        </form>
    </header>

    <?php if (!empty($assignments)) : ?>
        <?php foreach ($assignments as $assignment) : ?>
    <div class="list__row">
        <div class="list__item">
            <p class="bold"><?= $assignment['CourseName'] ?></p>
            <p><?= $assignment['Description'] ?></p>
        </div>
        
        <div class="list__removeItem">
            <a href=".?action=show_update_assignment_form&assignment_id=<?= $assignment['ID'] ?>" style="margin-right: 10px;">Edit</a>

            <form action="." method="post" style="display: inline;">
                <input type="hidden" name="action" value="delete_assignment">
                <input type="hidden" name="assignment_id" value="<?= $assignment['ID'] ?>">
                <button class="remove-button">❌</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>
    <?php else : ?>
        <p>No assignments exist for this course yet.</p>
    <?php endif; ?>
</section>

<p><a href="?action=show_add_form">Click here</a> to add a new assignment.</p>

<?php include('view/footer.php'); ?>