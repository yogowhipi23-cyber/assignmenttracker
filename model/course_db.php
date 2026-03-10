<?php
// Fetch all courses to populate the dropdown menu
function get_courses() {
    global $db;
    $query = 'SELECT * FROM courses ORDER BY CourseID';
    $statement = $db->prepare($query);
    $statement->execute();
    $courses = $statement->fetchAll();
    $statement->closeCursor();
    return $courses;
}

// Get a specific course name based on its ID
function get_course_name($course_id) {
    if (!$course_id) {
        return "All Courses";
    }
    global $db;
    $query = 'SELECT * FROM courses WHERE CourseID = :course_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':course_id', $course_id);
    $statement->execute();
    $course = $statement->fetch();
    $statement->closeCursor();
    $course_name = $course['CourseName'];
    return $course_name;
}
function update_course($course_id, $course_name) {
    global $db;
    $query = 'UPDATE courses SET CourseName = :course_name WHERE CourseID = :course_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':course_name', $course_name);
    $statement->bindValue(':course_id', $course_id);
    $statement->execute();
    $statement->closeCursor();
}
?>