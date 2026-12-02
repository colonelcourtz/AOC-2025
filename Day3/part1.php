<?php

$input_data = fopen("./input.txt", "r");
$joltageBank = [];
while (($line = fgets($input_data)) !== false) {
    $lineArr = str_split($line, 1);
    $filteredArr = array_filter(array_map('trim',$lineArr),'strlen');
    $originalArr = $filteredArr;
    sort($filteredArr);
    //print_r($filteredArr);
    $filteredArrLength = count($filteredArr);
    $highest = $filteredArr[$filteredArrLength-1];
            
    $highestKey = array_search($highest, $originalArr);
    

    if($highestKey === $filteredArrLength-1){
        
        // we need to check backwards through the original array to find the next highest number
        $secondHighest = $filteredArr[$filteredArrLength-2];
        $number = $secondHighest.$highest;
        $joltageBank[] = $number;
    }else{
        // we can split the array at this key and take the next highest from the split after this key
        $secondHalfArr = array_splice($originalArr, $highestKey+1);
        sort($secondHalfArr);
    
        $secondHalfArrLength = count($secondHalfArr);        
        $secondHighest = $secondHalfArr[$secondHalfArrLength-1];
        
        $number = $highest.$secondHighest;
        $joltageBank[] = $number;
    }
    

    

}
echo array_sum($joltageBank)."\n";