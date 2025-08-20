<?php

// membuat sebuah funcion bar dengan nama sayMyName

function sayMyName(){
    echo "halo, nama saya aditya <br>";
}

// memanggil sebuah function 
sayMyName();

//function dapat di panggil secara berulang-ulang

sayMyName();

// function parameter 

//membuat sebuah function baru nama

function nama($name){
    echo "halo nama saya $name <br>";
}

// memanggil sebuah function
sayMyName('aditya');

// function dapat di panggil secara berulang - ulang
nama("mukti");

// function yang menghasilkan data 
function say($hai){
    return "hello nama saya $hai";
}

// memanggil sebuah function 
echo say("aditya");

// function dapat di panggil secara berulang-ulang
echo say("mutiii");

// arrow function 

$myName = function($my){
    return "haloo , nama saya $my";
};
echo $myName("adityaa");

$hello = fn($my) => "halo nama saya $my";
echo $hello("mukti");


