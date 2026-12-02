<?php

$input_data = fopen("./testinput.txt", "r");
$joltageBank = [];
while (($line = fgets($input_data)) !== false) {
    $lineArr = str_split($line, 1);
    $filteredArr = array_filter(array_map('trim',$lineArr),'strlen');
    $originalArr = $filteredArr;
    sort($filteredArr);
    
    while(count($originalArr) > 12){                
        $lowestItem = array_values($filteredArr)[0];
        // Find the key of the lowest item in the original array and remove it
        $lowestKey = array_search($lowestItem, $filteredArr);
        unset($filteredArr[$lowestKey]);
        $lowestKeyOrig = array_search($lowestItem, $originalArr);
        unset($originalArr[$lowestKeyOrig]);        
    }
    $joltageBank[] = implode($originalArr);    
}
print_r($joltageBank);
//echo array_sum($joltageBank)."\n";