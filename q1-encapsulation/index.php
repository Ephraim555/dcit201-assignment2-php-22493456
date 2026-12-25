<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 1
declare(strict_types=1);


require 'StudentRecord.php';

    $studentrecord = new StudentRecord("12345678", "John Doe");
    $studentrecord->addScore("MATH 101", 85.5);
    echo "\n";
    $studentrecord->addScore("DCIT 440", 77.5);
    echo "\n";
    $studentrecord->addScore("CBAS 340", 97);
    echo "\n";
    $studentrecord->addScore("STAT 230", 116);
    echo "\n";
    $studentrecord->addScore("MATH 101", 77.9);
    echo "\n";
    $studentrecord->addScore("Dcit 0y1", 34);
    echo "\n";


    echo "Average Score: " . $studentrecord->getAverage();
    echo "\n";
    echo "Grade for DCIT 440: ".$studentrecord->getGrade("DCIT 440");
    echo "\n";
    echo " Grade for STAT 230: ".$studentrecord->getGrade("STAT 230");
    echo "\n";
    echo " Grade for CBAS 340: ".$studentrecord->getGrade("CBAS 340");
    echo "\n";

    echo "Name: ". $studentrecord->getName();
    echo "\n";
    echo "Score for DCIT 440: ". $studentrecord->getScore("DCIT 440");
    echo "\n";
    echo "Course Count: " . $studentrecord->getCourseCount();
    echo "\n";

    try{
        $studentrecord = new StudentRecord("22445678", "");
        $studentrecord->setName("");
    } catch(InvalidArgumentException $e) {
        echo $e->getMessage()."\n";
    }

    try{
        print_r($studentrecord->scores);
    } catch (Error $e){
        echo $e->getMessage()."\n";
    }
    try {
        $studentrecord->studentId = "22453436";
    } catch (Error $e){
        echo $e->getMessage(). "\n";
    }

    try{
        $studentrecord = new StudentRecord("1122", "Mensah");
    } catch (InvalidArgumentException $e){
        echo $e->getMessage();
    }

?>