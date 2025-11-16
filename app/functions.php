<?php

//function createUniqueId($name, $phone, $location){



 // md5($name . $phone . $location . time());

//}

function createID(){

 $timestamp = pack ('N', time());

 //5-byte tandom value(nachine+process)
 $random = random_bytes(5);


 //3-byte incrementing counter(static to persist across calls)

  static $counter = null;

 if ($counter === null) {

  $counter = random_int(0, 0xFFFFFF);

}

$counter = ($counter + 1) % 0xFFFFFF;



  $counterBytes = pack('N', $counter);

$counterBytes = substr($counterBytes,1,3);

  

 //combine all parts
 $binary = $timestamp . $random . $counterBytes;



 //Convert to 24-char hex string

$objectID = bin2hex($binary);
 

//Return as Object (similar to MangoDB strunture)



 return $objectID;

}



//Examle usage

//$obj = createID();

//print_r($obj);
