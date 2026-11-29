// Random Number Generator
// randomNum = Math.floor(Math.random() * 6) + 1; //this is a dice random generator

// randomNum = Math.floor(Math.random() * 100) + 1;// this generates random numbers between 1 to 100 

// max = 100;
// min = 50;

// randomNum = Math.floor(Math.random() * (max - min)) + min;
// console.log(randomNum);




const myButton = document.getElementById("myButton");
const Label1 = document.getElementById("Label1");
const Label2 = document.getElementById("Label2");
const Label3 = document.getElementById("Label3");

let randomNum1;
let randomNum2;
let randomNum3;
let max = 6;
let min = 1;

myButton.onclick = function(){
    randomNum1 = Math.floor(Math.random() * max) +1; 
    randomNum2 = Math.floor(Math.random() * max) +1; 
    randomNum3 = Math.floor(Math.random() * max) +1; 
    Label1.textContent = randomNum1;
    Label2.textContent = randomNum2;
    Label3.textContent = randomNum3;
}