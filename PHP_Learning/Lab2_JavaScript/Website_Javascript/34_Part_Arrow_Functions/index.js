// arrow functions = a concise way to write function expressions
//                   good for simple functions that you use only once
//                   (parameters) => some code


//////////////////////////////////////////
// first example

// // function declaration
// function hello() {
//     console.log('hello world');
// }

// // function expression
// const hello2 = function() {
//     console.log('hello world');
// }

// arrow function
// const hello3 = () => {
//     console.log('hello world');
// }
// const hello3 = () => console.log('hello world');

// // arrow function
// const hello3 = (name,age) => {
//     console.log(`Hello ${name}!`);
//     console.log(`You are ${age} years old!`);
// }

// // hello();
// // hello2();
// hello3("abdullah",34);

//////////////////////////////////////////
// second example

// setTimeout(hello,3000);
// function hello(){
//     console.log("Hello");
// }

// setTimeout(function(){
//     console.log("Hello");
// },3000);

// setTimeout(() => console.log("Hello"),3000);

//////////////////////////////////////////
// third example

const numbers = [1, 2, 3, 4, 5, 6, 7, 8];

//first way using forEach method with declared function
// numbers.forEach(displayNumbers);

// second way using forEach method with function expression
// numbers.forEach(function(num) {
//     console.log(num);
// });

// third way using forEach method with arrow function
// numbers.forEach((num) => console.log(num));


// function double (num) {
//     return Math.pow(num,2);
// }

// function displayNumbers (num) {
//     console.log(num);
// }

// function square (num) {
//     return num * num;
// }

// const squaredNumbers = numbers.map(square);
// using map method with arrow function
// const squaredNumbersArrow = numbers.map((num) => num * num);
// or 

// square all the numbers in the array using map method with arrow function
console.log("squared numbers:");
const squaredNumbersArrow = numbers.map((element) => Math.pow(element,2));
squaredNumbersArrow.forEach((element) => console.log(element));

// cube all the numbers in the array using map method with arrow function
console.log("cubed numbers:");
const cubedNumbersArrow = numbers.map((element) => Math.pow(element,3));
cubedNumbersArrow.forEach((element) => console.log(element));

// filter all the even numbers in the array using filter method with arrow function
const evenNumbers = numbers.filter((element) => element % 2 === 0);
console.log("even numbers:");
evenNumbers.forEach((element) => console.log(element));

// filter all the odd numbers in the array using filter method with arrow function
const oddNumbers = numbers.filter((element) => element % 2 !== 0);
console.log("odd numbers:");
oddNumbers.forEach((element) => console.log(element));

// // filter all the numbers greater than 4 in the array using filter method with arrow function
// const greaterThanFour = numbers.filter((element) => element > 4);
// console.log("numbers greater than 4:");
// greaterThanFour.forEach((element) => console.log(element));

// // sum all the numbers in the array using reduce method with arrow function
// const sum = numbers.reduce((accumulator, element) => accumulator + element, 0);
// console.log("sum of all numbers:", sum);

// // sum all the numbers in the array using reduce method with arrow function
// const sumsquared = numbers.reduce((accumulator, element) => accumulator + Math.pow(element, 2), 0);
// console.log("sum of squared numbers:", sumsquared);

// // sum all the numbers in the array using reduce method with arrow function
// const sumsquared2 = squaredNumbersArrow.reduce((accumulator, element) => accumulator + element);
// console.log("sum of squared numbers:", sumsquared2);


