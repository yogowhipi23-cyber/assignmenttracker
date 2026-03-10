<?php
require('model/database.php');
require('model/assignment_db.php');
require('model/course_db.php');

// Filter the input from the user
$assignment_id = filter_input(INPUT_POST, 'assignment_id', FILTER_VALIDATE_INT);
$course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
$action = filter_input(INPUT_POST, 'action');

if (!$action) {
    $action = filter_input(INPUT_GET, 'action');
    if (!$action) {
        $action = 'list_assignments';
    }
}

// Decide what to do
if ($action == 'list_assignments') {
    $assignments = get_assignments_by_course($course_id);
    $courses = get_courses(); // You'll need to write this function in course_db.php
    include('view/assignment_list.php');
} elseif ($action == 'delete_assignment') {
    if ($assignment_id) {
        delete_assignment($assignment_id);
        header("Location: .?course_id=$course_id");
    }
} elseif ($action == 'show_add_form') {
    $courses = get_courses();
    include('view/add_assignment.php'); // Or view_add_assignment.php based on your naming!
} elseif ($action == 'add_assignment') {
    if ($course_id && $description) {
        add_assignment($course_id, $description);
        header("Location: .?course_id=$course_id");
    } else {
        $error = "Invalid assignment data. Check all fields and try again.";
        include('view/error.php');
        exit();
    }
} elseif ($action == 'show_update_assignment_form') {
    if ($assignment_id) {
        $assignment = get_assignment($assignment_id);
        $courses = get_courses();
        include('view/update_assignment.php');
    }

} elseif ($action == 'update_assignment') {
    if ($assignment_id && $description && $course_id) {
        update_assignment($assignment_id, $description, $course_id);
        header("Location: .?course_id=$course_id");
    } else {
        echo "Error: Missing data to update assignment.";
    }

} elseif ($action == 'update_course') {
    $course_name = filter_input(INPUT_POST, 'course_name', FILTER_SANITIZE_SPECIAL_CHARS);
    if ($course_id && $course_name) {
        update_course($course_id, $course_name);
        // This assumes you have a course list view; otherwise, redirect to home
        header("Location: .?action=list_assignments");
    }
}

?>