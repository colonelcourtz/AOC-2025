<?php

$input_data = fopen("./testinput.txt", "r");
$joltageBank = [];
while (($line = fgets($input_data)) !== false) {
    $lineArr = str_split($line, 1);
    $filteredArr = array_filter(array_map('trim',$lineArr),'strlen');
    $originalArr = $filteredArr;
    $newNum = [];
    $offset = 0;
    
    while(count($filteredArr) > 0){
        
        // get the array without the last 11 digits
        if (count($filteredArr) > 11) {
            $n_11 = array_slice($filteredArr, 0, count($filteredArr) - 11);
        } else {
            $n_11 = $filteredArr;
        }
       echo 'Finding the biggest number in here:' . implode($n_11)."\n";
       $max = max($n_11);
       echo 'It\s '.$max."\n";
       $offset = array_search($max, $n_11);
       echo 'The offset is '.$offset."\n";
       if($offset === 0){
        $offset += 1;
       }
       
       $filteredArr = array_slice($filteredArr, $offset, count($filteredArr), true);       
       echo 'To the new number to do the same to looks like '.implode($filteredArr)."\n";       
       $newNum[] = $max;
    }
    
    $joltageBank[] = implode($filteredArr);

// 234234343478 
// HOW DO WE DO THIS ONE!?
// Can't just get rid of the smallest numbers till we have 12 numbers left.     
}
//print_r($joltageBank);
//echo array_sum($joltageBank)."\n";