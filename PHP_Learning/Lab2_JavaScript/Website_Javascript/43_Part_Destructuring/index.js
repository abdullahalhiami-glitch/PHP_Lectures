// destructuring = extract values from arrays and objects.
//                 then assign them to variables in a convenient way
//                 [] = to perform array desturcturing
//                 {} = to perform object desturcturing
//                 5 examples

/////////////////////////////////////////
// EXAMPLE 1 
// SWAP THE VALUE OF TWO VARIABLES

// let a = 1;
// let b = 2;

// // in the left side [a, b] we are using destructuring
// // in the right side we are creating a new array
// [a, b] = [b, a];

// console.log(a);
// console.log(b);

/////////////////////////////////////////
// EXAMPLE 2
// SWAP TWO ELEMENTS IN AN ARRAY

// const colors = ["red", "green", "blue", "white", "black"];

// // swaping the first and the last values in the array
// [colors[0], colors[4]] = [colors[4], colors[0]];

// console.log(colors);

/////////////////////////////////////////
// EXAMPLE 3
// ASSIGN ARRAY ELEMENTS TO VARIABLES

// const colors = ["red", "green", "blue", "white", "black"];

// // assinging the array to a new variables
// const [redColor, greenColor, blueColor, ...extraColors] = colors;

// console.log(redColor);
// console.log(greenColor);
// console.log(blueColor);
// console.log(extraColors);

/////////////////////////////////////////
// EXAMPLE 4
// EXTRACT VALUES FROM OBJECTS

// const Person1 = {
//     firstName: "Spongebob",
//     lastName: "Squarepants",
//     age: 30,
//     job: "Fry Cook",
// }
// const Person2 = {
//     firstName: "Patrick",
//     lastName: "Star",
//     age: 35,
// }

// // const {firstName, lastName, age, job} = Person1;

// // console.log(firstName);
// // console.log(lastName);
// // console.log(age);
// // console.log(job);

// const {firstName, lastName, age, job = "Unemployed"} = Person2;

// console.log(firstName);
// console.log(lastName);
// console.log(age);
// console.log(job);

/////////////////////////////////////////
// EXAMPLE 5
// DESTRUCTURE IN FUNCTION PARAMETERS

function displayPerson({firstName, lastName, age, job = "Unemployed"}){
    console.log(`Name: ${firstName} ${lastName}`);
    console.log(`Age: ${age}`);
    console.log(`Job: ${job}`);
}

const Person1 = {
    firstName: "Spongebob",
    lastName: "Squarepants",
    age: 30,
    job: "Fry Cook",
}
const Person2 = {
    firstName: "Patrick",
    lastName: "Star",
    age: 35,
}

displayPerson(Person1);
displayPerson(Person2);

