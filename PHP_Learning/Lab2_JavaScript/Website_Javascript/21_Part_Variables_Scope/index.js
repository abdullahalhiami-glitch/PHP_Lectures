// Variables scope = where a variable is recognized
//                   and accessible (Local Vs Global)

let x = 6;

function function1(){
  let x = 1;
  console.log("Hello this is function 1 ",x);
}

function function2(){
  let x = 2;
  console.log("Hello this is function 2 ",x);
}

function function3(){
  let x = 3;
  console.log("Hello this is function 3 ",x);
}

function function4(){
  let x = 4;
  console.log("Hello this is function 4 ",x);
}

function function5(){
  let x = 5;
  console.log("Hello this is function 5 ",x);
}

function function6(){
  console.log("Hello this is function 6 ",x);
}

// These functions have only accesse to their local variables
// even if the local variables have the same name as the global it will only response to their local variables 
// if the function doesn't have no local variable it will take the global variable instead
// think of it like houses you can't see what's inside your nieghbor's house you only see what's inside your house
function1();
function2();
function3();
function4();
function5();

// This have accesse to our global variable x 
function6();
