<?php
class StudentModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "student");
    }

    public function addStudent($names, $marks, $age, $email) {
        $sql = "INSERT INTO registration(names, marks, age, email)
                VALUES('$names', '$marks', '$age', '$email')";
        $this->conn->query($sql);
    }

    public function getStudents() {
        return $this->conn->query("SELECT * FROM registration");
    }
}
?>
