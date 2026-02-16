<?php
require_once "../Model/studentmodal.php";

class StudentController {
    private $model;

    public function __construct() {
        $this->model = new StudentModel();
    }

    public function save() {
        if (isset($_POST['submit'])) {
            $this->model->addStudent(
                $_POST['names'],
                $_POST['marks'],
                $_POST['age'],
                $_POST['email']
            );
        }
    }

    public function show() {
        return $this->model->getStudents();
    }
}
?>
