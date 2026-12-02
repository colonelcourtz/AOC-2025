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

    while($trackingNumber < 1){
        $trackingNumber += 100;
    }

    while($trackingNumber > 99){
        $trackingNumber -= 100;
    }
    if($trackingNumber === 0){
        $zeroTracker += 1;
    }
    
    
}
echo $zeroTracker;
fclose($input_data);
exit;