// .map() = accepts a callback and applies that function
//          to each element of an array, then returns a new array

//          the difference between the .forEach() and .map() is the .map() returns a new array on the other hand .forEach can't return a new array

///////////////////////////////////////////////////
// example one

// console.log("Natural array");
// const numbers = [1, 2, 3, 4, 5];
// numbers.forEach(displayArray);
// console.log("Squared array");
// const squares = numbers.map(square);
// squares.forEach(displayArray);
// console.log("Cubed array");
// const cubes = numbers.map(cube);
// cubes.forEach(displayArray);

// // function to square all the numbers in the array by 2
// function square(element){
//     return Math.pow(element, 2);
// }

// // function to cube all the numbers in the array by 3
// function cube(element){
//     return Math.pow(element, 3);
// }

// function displayArray(element){
//     console.log(element);
// }

///////////////////////////////////////////////////
// example two

// const students = ["Spongebob", "Patrick", "Squidward", "Sandy" ];
// const studentsUpper = students.map(uppercase);
// const studentsLower = students.map(lowercase);
// const studentsCaptialize = studentsLower.map(capitalize);

// console.log(students)
// console.log(studentsUpper)
// console.log(studentsLower)
// console.log(studentsCaptialize)

// function uppercase(element){
//     return element.toUpperCase();
// }

// function lowercase(element){
//     return element.toLowerCase();
// }

// function capitalize(element){
//     return element.charAt(0).toUpperCase() + element.slice(1).toLowerCase();
// }

///////////////////////////////////////////////////
// example three
// for formatting dates

const dates = ['2022-5-15', '1971-7-17', '1940-8-18', '1980-3-13', '2026-5-6'];

const formattedDate = dates.map(formatDate);
console.log(formattedDate);

function formatDate(element){
    const parts = element.split('-');
    return `${parts[1]}/${parts[2]}/${parts[0]}`
}
