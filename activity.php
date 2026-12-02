<?php

//#2
$fullName = "Sapian, Angel Thom A.";
$course = "Bachelor of Science in Information Technology";
$yearLevel = "3rd Year";
$address = "Himaao Pili, Camarines Sur";
$school = "Camarines Sur Polytechnic Colleges";
$age = 23;
$averageGrade = 75;
$studentStatus = "Student";

//#4
ECHO "Full Name: $fullName<br>";//This is my Full Name;
echo "Course: $course<br>";//This is my choosen Course;
EcHo "Year Level: $yearLevel<br>";//This is my current year Level;
ECHO "Address: $address<br>";//This is where I lived;
echo "School: $school<br>";//This is my School Name;
EcHo "Age: $age<br>";//This is my current Age;
ECHO "Average Grade: $averageGrade<br>";//This is my Average last School Year;
echo "Student Status: $studentStatus<br>";//This is my current status;

//#5
print "Course: $course<br>";


//#6
$classmates = array("Tomas", "Friend", "Martin", "Jorgie", "Roaz");
print_r($classmates);
echo "<br>";


//#7 & 8
define("SCHOOL_NAME", "Camarines Sur Polytechnic Colleges");
ECHO "School Name Constant: " . SCHOOL_NAME . "<br>";


//#9
$hobbies = array("Cycling", "Running", "Edurance");
echo "Hobbies: " . $hobbies[0] . ", " . $hobbies[1] . ", " . $hobbies[2] . "<br>";


//#10
$middleName = "A.";
$middleName = NULL;
var_dump($middleName);

?>