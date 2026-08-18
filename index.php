<?php

// GRADE
$delaCruz_grade = 95;

        // Determine Grade
  if ($delaCruz_grade >= 90 && $delaCruz_grade <= 100) {
    $letterGrade = 'A';
} elseif ($delaCruz_grade >= 80 && $delaCruz_grade <= 89) {
    $letterGrade = 'B';
} elseif ($delaCruz_grade >= 70 && $delaCruz_grade <= 79) {
    $letterGrade = 'C';
} elseif ($delaCruz_grade >= 60 && $delaCruz_grade <= 69) {
    $letterGrade = 'D';
} elseif ($delaCruz_grade >= 0 && $delaCruz_grade <= 59) {
    $letterGrade = 'F';
} else {
    $letterGrade = 'Invalid';
}

        // Determine Remarks (Passed if >=74.5, else Failed)
  if ($delaCruz_grade >= 74.5 && $delaCruz_grade <= 100) {
    $remarks = 'Passed';
} elseif ($delaCruz_grade >= 0 && $delaCruz_grade < 74.5) {
    $remarks = 'Failed';
} else {
    $remarks = 'Invalid Grade';
}

        // Output
    echo "Numeric Grade: " . $delaCruz_grade . "<br>";
    echo "Letter Grade: " . $letterGrade . "<br>";
    echo "Remarks: " . $remarks;


?>