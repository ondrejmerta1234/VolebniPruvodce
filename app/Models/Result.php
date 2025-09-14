<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = ['answers'];
    protected $answers = [];
    
    private $parties_answers = [
        "ANO 2011" => [2, 0, -1, 1, 2, 1, -1, 2, 1, 0, -2, 1, 0, 1, -1, 1, 0],
        "SPOLU" => [1, 2, -2, 1, 1, 1, -1, -1, 2, 1, 1, 1, 0, 2, 2, 0, 1],
        "Piráti" => [-1, 2, -2, 1, 1, 0, -2, 0, 2, -1, 2, 2, 1, 2, 1, 1, 2],
        "STAN" => [-1, 2, -2, -1, 1, 1, -2, -1, 2, 1, 2, 1, 1, 2, 1, 1, 2],
        "SPD" => [2, -2, 2, 1, 1, 1, 1, 2, 1, 0, -2, 0, 0, 0, -2, 0, -2],
        "Přísaha" => [2, -2, 2, 1, 1, 1, 1, 2, 2, 0, -2, 1, 0, 0, -1, 0, -1],
        "Stačilo!" => [2, -2, 2, 2, 2, 0, 0, 2, 2, -2, -2, 2, 1, 0, -2, 2, 1],
        "Motoristé sobě" => [2, 0, -1, 2, 1, 2, 0, 1, 1, 1, -2, 1, 0, 1, -1, 1, 0],
        "Authoritarian" => [2, -1, -1, 0, 2, 2, -1, 0, 2, 1, -1, 2, 2, 1, 2, 1, 2],
        "Libertarian" => [-1, -1, 1, 2, -2, -1, 2, -1, 1, 2, -1, -2, -2, -1, -1, -2, -2],
        "Leftist" => [-2, 1, 2, -2, 2, -1, -2, 2, 2, -2, 2, 2, 2, 1, -1, 2, 1],
        "Rightist" => [2, 1, 0, 2, -1, 2, 2, -1, 2, 2, -1, -2, -2, 1, 2, -2, -2]
    ];

    public function __construct($answers = [])
    {
        $this->answers = $answers;
    }

    public function calculateResults() 
    {
        $scores = [
            "ANO 2011" => 0,
            "SPOLU" => 0,
            "Piráti" => 0,
            "STAN" => 0,
            "SPD" => 0,
            "Přísaha" => 0,
            "Stačilo!" => 0,
            "Motoristé sobě" => 0,
            "Authoritarian" => 0,
            "Libertarian" => 0,
            "Leftist" => 0,
            "Rightist" => 0
        ];

        foreach($this->parties_answers as $party => $party_answers) {
                $score = 0;
                $answered = 0;
                for($i = 0; $i < count($this->answers); $i++) {
                    if (isset($this->answers[$i]) && isset($party_answers[$i])) {
                        $score += 1 - abs($this->answers[$i] - $party_answers[$i]) / 4;
                        $answered++;
                    }
            }
            if($answered > 0){
            $scores[$party] = $score / $answered * 100;
            }else
            {
                $scores[$party] = 0;
            }
        }

        arsort($scores);

        return $scores;
    }
    


}
