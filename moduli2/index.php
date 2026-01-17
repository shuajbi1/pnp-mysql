<?php

$School_Name = "Digital School";
echo ("i go to $School_Name")."<hr>";

$numri = 10;
echo ("ne klas jane: $numri nxenes")."<br>";

$the_string = "Ju jeni klasa ma e mire";

echo strlen($the_string)."<hr>";

echo str_word_count($the_string)."<hr>";

echo str_replace("mire", "zhurmshme", $the_string)."<hr>";

echo strrev($the_string)."<hr>";
?>