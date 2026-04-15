<?php
use Funct\Collection;
use function Functional\map;
use function Functional\reduce_left;


$image = [
  ['*','*','*','*'],
  ['*',' ',' ','*'],
  ['*',' ',' ','*'],
  ['*','*','*','*']
];


function enlargeArrayImage ($image) { 
    return $image;
}

print_r (enlargeArrayImage($image));