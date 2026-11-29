// function declaration = define a reusable block of code 
//                        that performs a specific task

// function hello(){
//     console.log("Hello!");
// }

// function expressions = a way to define function as
//                        values or variables

///////////////////////////////////////////////////////
// summary for function expressions
// function expressions = a way to define functions as 
//                        values or variables
//                        when they are used
//  1. Callbacks in asynchronous operations
//  2. Higher-Order Functions
//  3. Closures
//  4. Event Lisnteners

const hello = function(){
    console.log("Hello");
}
hello();

setTimeout(function(){
    console.log("Goodbye");
}, 5000);
///////////////////////////////////////////////////////

///////////////////////////////////////////
// first example of function expression

// const hello = function(){
//     console.log("Hello!");
// }
// hello();

// setTimeout(hello, 3000);

// we can also define the function directly inside the setTimeout() method as an anonymous function (a function without a name)
// we can use an entire function as an argument to another function, this is called a callback function

// setTimeout(function(){
//     console.log("Hello!");
// }, 3000);

///////////////////////////////////////////
// second example of function expression

const numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

//  we can pass an entire function as an argument to another function, this is called a callback function
const squares = numbers.map(function(element){
    return Math.pow(element, 2);
})
console.log(squares);

const cubes = numbers.map(function(element){
    return Math.pow(element, 3);
})
console.log(cubes);

const evenNum = numbers.filter(function(element){return element % 2 === 0; })
const evenNum2 = squares.filter(function(element){return element % 2 === 0; })
const evenNum3 = cubes.filter(function(element){return element % 2 === 0; })
console.log(evenNum);
console.log(evenNum2);
console.log(evenNum3);

const oddNum = numbers.filter(function(element){return element % 2 === 1; })
const oddNum2 = squares.filter(function(element){return element % 2 === 1; })
const oddNum3 = cubes.filter(function(element){return element % 2 === 1; })
console.log(oddNum);
console.log(oddNum2);
console.log(oddNum3);

const total = numbers.reduce(function(accumulator, element){
    return accumulator + element;
})
console.log(`The total is $${total}.`);

const total2 = squares.reduce(function(accumulator, element){
    return accumulator + element;
})
console.log(`The total is $${total2}.`);

const total3 = cubes.reduce(function(accumulator, element){
    return accumulator + element;
})
console.log(`The total is $${total3}.`);






// function square(element){
//     return Math.pow(element, 2);
// }
