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

function checkIfInvalid($number){
    if(strlen($number) % 2 != 0){
        return false; // Odd values must be true
    }
    // Split the number in half and check if the 2 halves are the same, if they are we are repeating
    $splitNum = str_split($number, strlen($number)/2);
    if($splitNum[0] === $splitNum[1]){
        return true;
    }
    return false;
}