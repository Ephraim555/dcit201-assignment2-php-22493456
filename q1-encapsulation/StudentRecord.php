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
            echo "Course Code must match '*four capital letters, a space  and three digits*' format. Invalid course code added: ".$courseCode;
        return false;
    }
    if ($score < 0 || $score >100){
        echo "Invalid score added for ".$courseCode.". Score must be between 0 and 100";
        return false;
    }
    if (isset($this->scores[$courseCode])){ 
        echo $courseCode . " has already been added! "."\n";
        return false;
    }
    $this->scores[$courseCode] = $score;
    echo $courseCode . ": ". $score ." successfully added!";
    return true;
}

    public function getScore(string $courseCode): ?float{
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int{
        return count($this->scores);
    }

    public function getAverage(): float{
        if ($this->getCourseCount() == 0){
            return 0.00;
        }
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string{
        if ($this->getScore($courseCode) === null){
            return "N/A";
        }
        return match (true){
            $this->scores[$courseCode] >= 80 => "A",
            $this->scores[$courseCode] >= 75 => "B+",
            $this->scores[$courseCode] >= 70 => "B",
            $this->scores[$courseCode] >= 65 => "C+",
            $this->scores[$courseCode] >= 60 => "C",
            $this->scores[$courseCode] >= 55 => "D+",
            $this->scores[$courseCode] >= 50 => "D",
            $this->scores[$courseCode] >= 45 => "E",
            default => "F"
        };
    }
}