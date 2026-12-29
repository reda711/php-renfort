<?php


function formatPrix($centimes) : string{
    $result = $centimes / 100;
    $result = number_format($result , 2 , ",");
    return $result . " MAD"; 
};


echo formatPrix(8000) ;