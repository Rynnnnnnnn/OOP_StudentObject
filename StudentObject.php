<?php

class Course {
    public $name;
    public $cost;

    public function __construct($name) {
        $this->name = $name;
        $this->cost = 1450; // Fixed cost per course
    }
}

class Student {
    public $name;
    public $courses = [];
    public $totalFee = 0;

    public function __construct($name) {
        $this->name = $name;
    }

    public function enrollCourse(Course $course) {
        $this->courses[] = $course;
        $this->calculateTotalFee();
    }

    public function dropCourse($courseName) {
        foreach ($this->courses as $index => $course) {
            if ($course->name === $courseName) {
                unset($this->courses[$index]);
                $this->courses = array_values($this->courses);
                $this->calculateTotalFee();
                return true;
            }
        }
        return false; // Course not found
    }

    public function calculateTotalFee() {
        $this->totalFee = 0;
        foreach ($this->courses as $course) {
            $this->totalFee += $course->cost;
        }
    }

    public function displayEnrolledCourses() {
        echo "Student: {$this->name}\n";
        echo "Enrolled Courses:\n";
        foreach ($this->courses as $course) {
            echo "- {$course->name} ({$course->cost} PHP)\n";
        }
        echo "Total Enrollment Fee: {$this->totalFee} PHP\n";
    }
}