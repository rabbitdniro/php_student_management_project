<?php

class StudentManager
{
    // Returns an array of all student objects
    public function getAllStudents()
    {
        $result = file_get_contents(__DIR__ . '/../data/students.json');
        $result = json_decode($result, true);
        return $result;
    }

    // Finds and returns a single student
    public function getStudentById($id)
    {
        $students = $this->getAllStudents();
        foreach ($students as $student) {
            if ($student['id'] == $id) {
                return $student;
            }
        }

        return null;
    }

    // Appends a new student to the file
    public function create($data)
    {
        $students = $this->getAllStudents();
        $students[] = $data;
        file_put_contents(__DIR__ . '/../data/students.json', json_encode($students, JSON_PRETTY_PRINT));
    }

    // Finds the student by ID and updates their details
    public function update($id, $data)
    {
        $students = $this->getAllStudents();
        foreach ($students as $index => $student) {
            if ($student['id'] == $id) {
                $students[$index] = array_merge($student, $data);
                file_put_contents(__DIR__ . '/../data/students.json', json_encode($students, JSON_PRETTY_PRINT));
                return;
            }
        }

        return null;
    }

    // Removes the student from the array and saves the file
    public function delete($id)
    {
        $students = $this->getAllStudents();
        foreach ($students as $index => $student) {
            if ($student['id'] == $id) {
                unset($students[$index]);
                file_put_contents(__DIR__ . '/../data/students.json', json_encode(array_values($students), JSON_PRETTY_PRINT));
                return;
            }
        }

        return null;
    }
}
;