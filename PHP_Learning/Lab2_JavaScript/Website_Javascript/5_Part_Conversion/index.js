// type conversion = change the datatype of one value to other forms of datatypes.
//      (strings, numbers, booleans)

//1.
//the will print a string if you enter 25 
// let age = window.prompt("How old are you? ");
// age +=1; //result will be 251 because it merges string
//console.log(age, typeof age);

//2.
//But here we convert it to a number using Number() function
// let age = window.prompt("How old are you? ");
// age = Number(age);
// age +=1; //result will be 26 because it merges string
// console.log(age, typeof age);

//3.
//Converting strings, numbers, booleans
// let x = "sushi"; // Nan if its type is a numer but not a number
// let y = "sushi";// it converts it to string
// let z = "sushi";// it converts it to boolean true

// let x = "0"; // it converts it to a number
// let y = "0";// it converts it to a string
// let z = "0";// it converts it to a boolean true

// let x = ""; // it converts it to a number zero
// let y = "";// it converts it to a string without value empty string
// let z = "";// it converts it to a boolean false

//converting unassigned varaibles
let x;//this will result in a Nan number
let y; // undefined string
let z;//  and a false value

x = Number(x);
y = String(y);
z = Boolean(z);

console.log(x, typeof x);
console.log(y, typeof y);
console.log(z, typeof z);