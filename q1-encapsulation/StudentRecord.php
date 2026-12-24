<?php 
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 1
declare(strict_types=1);

class StudentRecord{
    private array $scores = [];
    
    function __construct(public readonly string $studentId, private string $name)
    {
        if (!preg_match('/^\d{8}$/D', $studentId)) {
    throw new InvalidArgumentException("ID must be exactly 8 digits");
        }
        $this->setName($name);
    }

    public function setName(string $name){
        $name = trim($name);
        if ($name === ''){
            throw new InvalidArgumentException("Name must not be empty");
        } 
        $this->name = $name;
    }

    public function getName(): string{
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool{
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode)){
            echo "Course Code must match '*four capital letters, a space  and three digits*' \n";
        return false;
    }
    if ($score < 0 || $score >100){
        echo "Score must be between 0 and 100 \n";
        return false;
    }
    if (isset($this->scores[$courseCode])){ 
        echo "Course has already been added! \n";
        return false;
    }
    $this->scores[$courseCode] = $score;
    return true;
}

    public function getScore(string $courseCode): float{
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int{
        return count($this->scores);
    }

    public function getAverage(): float{
        if ($this->getCourseCount() == 0){
            return 0.00;
        }
        return array_sum($this->scores) / $this->getCourseCount();
    }

    public function getGrade(string $courseCode){
        if ($this->scores[$courseCode] === null){
            echo "N/A";
        } elseif ($this->scores[$courseCode] >= 80){
            echo "A";
        } elseif ($this->scores[$courseCode] >= 75){
            echo "B+";
        } elseif ($this->scores[$courseCode] >= 70){
            echo "B";
        } elseif ($this->scores[$courseCode] >= 65){
            echo "C+";
        } elseif ($this->scores[$courseCode] >= 60){
            echo "C";
        } elseif ($this->scores[$courseCode] >= 55){
            echo "D+";
        } elseif ($this->scores[$courseCode] >= 50){
            echo "D";
        } elseif ($this->scores[$courseCode] >= 45){
            echo "E";
        } else {
            echo "F";
        }
    }
}