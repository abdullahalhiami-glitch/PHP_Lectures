// spread operator = ... allows an iterable such as an 
//                   array or string to be extanded 
//                   into seperate elements
//                   (unpacks the elements)

///////////////////////////////////////
// with numbers
let numbers = [1, 2, 3, 4, 5];
// to find the maximum and the minimum number in the array
// let maximum = Math.max(numbers); // this will return NaN
// but instead the solution is to use the spread operator to seperate the elements of the array think of it like opening a box and getting all the items in that box ...number
let maximum = Math.max(...numbers);
let minimum = Math.min(...numbers);
console.log(`Max number in the array is ${maximum}`);
console.log(`Min number in the array is ${minimum}`);

///////////////////////////////////////
// with string
let username = "Abdullah Al-Hiami Design";

// An array of letters from the username we converted it to an array of letters
let letters = [...username];
console.log(letters);

// use join to join all the letters together and you can insert letters between them, too.
let lettersJoin = [...username].join("-");
console.log(lettersJoin);

///////////////////////////////////////
// Another example
let fruits = ["apple", "orange", "banana", "cocunut", "mango"];

let vegetables = ["carrots", "celery", "potatoes"];

// this will create a shallow copy of the array fruit
let newFruits = [...fruits];

// this will create a shallow copy of two arrays 
// and this can allow us to combined two arrays
let foods = [...fruits, ...vegetables, "eggs", "milk"];
console.log(foods);