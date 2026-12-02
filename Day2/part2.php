<?php

$input_data = fopen("./input.txt", "r");
$invalidNumbers = [];
while (($line = fgets($input_data)) !== false) {
    $dataArr = explode(',', $line);
    foreach($dataArr as $dataPairString){


        // For each of the numbers in the range between dataPair1 
        $dataPair = explode('-', $dataPairString);
        $lower = $dataPair[0];
        $higher = $dataPair[1];
        
        while($lower <= $higher){
            // Check if invalid and if so put into array of invalid number to be totalled
            if(checkIfInvalid($lower)){                
                $invalidNumbers[] = $lower;
            }
            $lower +=1;
        }                                
    }   
}
// Total the values and echo out
echo array_sum($invalidNumbers)."\n";


// Check if invalid (i.e. there is repetition in the number)
// Split the number into incrementally larger chunks and compare 
// Check if first and second chunks are the same AND that if we uniqueify the 
// array we only get 1 value
// Return true if invalid, false if valid
function checkIfInvalid($number){
    $split = 1;
    
    while($split <= strlen($number)/2){        
        $splitNum = str_split($number, $split);                
        if($splitNum[0] === $splitNum[1] && count(array_unique($splitNum)) === 1){                        
            return true;
        }
        $split +=1;
    }        
    return false;
}
