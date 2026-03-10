<?php
// Get assignments filtered by course
function get_assignments_by_course($course_id) {
    global $db;
    if ($course_id) {
        $query = 'SELECT A.ID, A.Description, C.CourseName 
                  FROM assignments A 
                  LEFT JOIN courses C ON A.CourseID = C.CourseID 
                  WHERE A.CourseID = :course_id 
                  ORDER BY A.ID';
    } else {
        $query = 'SELECT A.ID, A.Description, C.CourseName 
                  FROM assignments A 
                  LEFT JOIN courses C ON A.CourseID = C.CourseID 
                  ORDER BY C.CourseID';
    }
    $statement = $db->prepare($query);
    if ($course_id) {
        $statement->bindValue(':course_id', $course_id);
    }
    $statement->execute();
    $assignments = $statement->fetchAll();
    $statement->closeCursor();
    return $assignments;
}

// Delete an assignment
function delete_assignment($assignment_id) {
    global $db;
    $query = 'DELETE FROM assignments WHERE ID = :assignment_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':assignment_id', $assignment_id);
    $statement->execute();
    $statement->closeCursor();
}
function add_assignment($course_id, $description) {
    global $db;
    $query = 'INSERT INTO assignments (Description, CourseID) 
              VALUES (:descr, :course_id)';
    $statement = $db->prepare($query);
    $statement->bindValue(':descr', $description);
    $statement->bindValue(':course_id', $course_id);
    $statement->execute();
    $statement->closeCursor();
}
// Get a single assignment's details to pre-fill the update form
function get_assignment($assignment_id) {
    global $db;
    $query = 'SELECT * FROM assignments WHERE ID = :assignment_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':assignment_id', $assignment_id);
    $statement->execute();
    $assignment = $statement->fetch();
    $statement->closeCursor();
    return $assignment;
}

// The actual SQL UPDATE function
function update_assignment($assignment_id, $description, $course_id) {
    global $db;
    $query = 'UPDATE assignments 
              SET Description = :descr, CourseID = :course_id 
              WHERE ID = :assignment_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':descr', $description);
    $statement->bindValue(':course_id', $course_id);
    $statement->bindValue(':assignment_id', $assignment_id);
    $statement->execute();
    $statement->closeCursor();
}
?>