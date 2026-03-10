<?php include('view/header.php'); ?>

<section id="add" class="add">
    <h2>Add Assignment</h2>
    <form action="." method="post" id="add__form" class="add__form">
        <input type="hidden" name="action" value="add_assignment">

        <div class="add__inputs">
            <label>Course:</label>
            <select name="course_id" required>
                <option value="">Please select</option>
                <?php foreach ($courses as $course) : ?>
                    <option value="<?= $course['CourseID'] ?>">
                        <?= $course['CourseName'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Description:</label>
            <input type="text" name="description" maxlength="120" placeholder="Description" required>
        </div>

        <div class="add__addItem">
            <button class="add-button bold">Add</button>
        </div>
    </form>
</section>

<p><a href="index.php?action=list_assignments">View Full List</a></p>

<?php include('view/footer.php'); ?>