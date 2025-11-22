<?php
// CRUD Operations on a List of Class Type (with Validations) 
// Scenario: 
// You are designing a Course Management System for an organization. The system needs to maintain a list of all 
// courses offered by the company. Each course will have details such as courseId, courseName, duration, and fee. 
// The goal is to: 
//  Store multiple Course objects in a list. 
//  
//  Perform CRUD (Create, Read, Update, Delete) operations with proper validations and error handling. 
// Requirements: 
// 1. Create a Class Course 
// Each course should have: 
//  courseId (unique, integer) 
//  courseName (non-empty string) 
//  duration (in hours, positive integer) 
//  fee (positive number) 
// Include: 
//  A constructor to initialize these values. 
//  A __str__ or toString() method to display course details. 
// 2. Create a Class CourseManager 
// This class manages a list of Course objects and provides methods to perform CRUD operations. 
// Implement the following methods: 
// a) addCourse(course) 
//  Add a course to the list. 
//  Validation: 
// o courseId must be unique. 
// o courseName, duration, and fee must be valid. 
//  If invalid, raise an appropriate exception or show an error message. 
// b) viewCourses() 
//  Display all courses in a readable format. 
//  If the list is empty, print “No courses available.” 
// c) searchCourseById(courseId) 
//  Return course details if found, else print “Course not found.” 
// d) updateCourse(courseId, **kwargs) 
//  Update one or more details (e.g., name, fee, duration). 
//  Validation: 
// o Course must exist. 
// o New values must be valid. 
// e) deleteCourse(courseId) 
//  Remove a course by ID. 
//  Validation: 
// o Course must exist before deletion. 
// f) getTotalCourses() 
//  Return the total count of available courses.





class Course
{
    private $courseId;
    private $courseName;
    private $duration;
    private $fee;

    public function __construct($courseId, $courseName, $duration, $fee)
    {
        $this->setCourseId($courseId);
        $this->setCourseName($courseName);
        $this->setDuration($duration);
        $this->setFee($fee);
    }


    public function getCourseId()
    {
        return $this->courseId;
    }
    public function getCourseName()
    {
        return $this->courseName;
    }
    public function getDuration()
    {
        return $this->duration;
    }
    public function getFee()
    {
        return $this->fee;
    }

 
    public function setCourseId($id)
    {
        if (!is_numeric($id) || $id <= 0) {
            throw new Exception("Invalid Course ID!");
        }
        $this->courseId = $id;
    }

    public function setCourseName($name)
    {
        if (empty($name)) {
            throw new Exception("Course name cannot be empty!");
        }
        $this->courseName = $name;
    }

    public function setDuration($duration)
    {
        if (!is_numeric($duration) || $duration <= 0) {
            throw new Exception("Duration must be a positive number!");
        }
        $this->duration = $duration;
    }

    public function setFee($fee)
    {
        if (!is_numeric($fee) || $fee <= 0) {
            throw new Exception("Fee must be a positive value!");
        }
        $this->fee = $fee;
    }

    public function __toString()
    {
        return "ID: {$this->courseId} | Name: {$this->courseName} | Duration: {$this->duration} hrs | Fee: {$this->fee}";
    }
}

 
class CourseManager
{

    private $courses = [];

  
    public function addCourse($course)
    {
        foreach ($this->courses as $c) {
            if ($c->getCourseId() == $course->getCourseId()) {
                echo "Error: Course ID already exists!\n";
                return;
            }
        }
        $this->courses[] = $course;
        echo "Course added successfully!\n";
    }

 
    public function viewCourses()
    {
        if (empty($this->courses)) {
            echo "No courses available.\n";
            return;
        }
        foreach ($this->courses as $c) {
            echo $c . "\n";
        }
    }

 
    public function searchCourseById($id)
    {
        foreach ($this->courses as $c) {
            if ($c->getCourseId() == $id) {
                return $c;
            }
        }
        return null;
    }

 
    public function updateCourse($id, $name = null, $duration = null, $fee = null)
    {
        $course = $this->searchCourseById($id);

        if (!$course) {
            echo "Course not found!\n";
            return;
        }

        try {
            if ($name !== null && $name !== "") {
                $course->setCourseName($name);
            }
            if ($duration !== null && $duration > 0) {
                $course->setDuration($duration);
            }
            if ($fee !== null && $fee > 0) {
                $course->setFee($fee);
            }
            echo "Course updated successfully!\n";
        } catch (Exception $e) {
            echo "Update Error: " . $e->getMessage() . "\n";
        }
    }

  
    public function deleteCourse($id)
    {
        foreach ($this->courses as $index => $c) {
            if ($c->getCourseId() == $id) {
                unset($this->courses[$index]);
                $this->courses = array_values($this->courses);
                echo "Course deleted successfully!\n";
                return;
            }
        }
        echo "Course not found!\n";
    }

 
    public function getTotalCourses()
    {
        return count($this->courses);
    }
}

 
$manager = new CourseManager();

do {
    echo "\n--- Course Management System ---\n";
    echo "1. Add Course\n";
    echo "2. View All Courses\n";
    echo "3. Search Course By ID\n";
    echo "4. Update Course\n";
    echo "5. Delete Course\n";
    echo "6. Total Courses\n";
    echo "7. Exit\n";

    $choice = readline("Enter your choice: ");

    switch ($choice) {

        case 1:
            try {
                $id = readline("Enter Course ID: ");
                $name = readline("Enter Course Name: ");
                $duration = readline("Enter Duration (hours): ");
                $fee = readline("Enter Fee: ");

                $course = new Course($id, $name, $duration, $fee);
                $manager->addCourse($course);
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
            break;

        case 2:
            $manager->viewCourses();
            break;

        case 3:
            $id = readline("Enter Course ID to search: ");
            $course = $manager->searchCourseById($id);
            echo $course ? $course . "\n" : "Course not found!\n";
            break;

        case 4:
            $id = readline("Enter Course ID to update: ");
            $name = readline("Enter new name (leave blank to skip): ");
            $duration = readline("Enter new duration (0 to skip): ");
            $fee = readline("Enter new fee (0 to skip): ");

            $manager->updateCourse(
                $id,
                $name !== "" ? $name : null,
                $duration > 0 ? $duration : null,
                $fee > 0 ? $fee : null
            );
            break;

        case 5:
            $id = readline("Enter Course ID to delete: ");
            $manager->deleteCourse($id);
            break;

        case 6:
            echo "Total Courses: " . $manager->getTotalCourses() . "\n";
            break;

        case 7:
            echo "Exiting...\n";
            break;

        default:
            echo "Invalid choice! Try again.\n";
    }
} while ($choice != 7);

?>




 