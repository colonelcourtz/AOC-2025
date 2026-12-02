<?php

$input_data = fopen("./input.txt", "r");

$trackingNumber = 50;
$zeroTracker = 0;

// Read in each line one by one
while (($line = fgets($input_data)) !== false) {        
    $direction = substr($line, 0, 1);
    $distance = (int)trim(substr($line, 1));    
    
    if($direction === 'L') {
        $trackingNumber -= $distance;
    } else {
        $trackingNumber += $distance;
    }

    if($trackingNumber == 0){
        $zeroTracker +=1;
    }

    if($trackingNumber > 99){
        $zeroTracker +=1;
        $trackingNumber -= 101;
    }

    if($trackingNumber <0){
        $zeroTracker +=1;
        $trackingNumber += 99;
    }

    //0 - 99 - 0 - 99 - 0

}
echo "how many 0s have we seen? ".$zeroTracker."\n\n";
fclose($input_data);
exit;

// 6357 is too high
// 6316 is too high
// 3502 is wrong
// 3552 is wrong
/// 6289 is correct -- HOW DO WE GET THE ABOVE TO OUTPUT THIS VALUE???