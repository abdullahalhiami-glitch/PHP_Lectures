// forEach = method used to iterate over elements
//           of an array and apply a specified function (callback)
//           to each element

//           array.forEach(callback)
//           behind the sences the forEach method will proivde us with 
//           element, index, array are provided

///////////////////////////////////////////////////////
// example one

// let numbers = [1, 2, 3, 4, 5, 6];

// // to print each element individual we make a function then we use it as a callback for the forEach(callback) method

// // numbers.forEach(double);
// numbers.forEach(cube);
// numbers.forEach(displayNumbers);

// // double each element
// function double(element, index, array){
//     array[index] = element * 2;
// }

// // triple each element
// function triple(element, index, array){
//     array[index] = element * 3;
// }

// // square each element
// function square(element, index, array){
//     array[index] = Math.pow(element, 2);
// }

// // cube each element
// function cube(element, index, array){
//     array[index] = Math.pow(element, 3);
// }


// // display each element
// function displayNumbers(number){
//     console.log(number);
// }

///////////////////////////////////////////////////////
// example two

let fruits = ["apple", "orange", "banana", "coconut" ];

fruits.forEach(displayFruits);
fruits.forEach(uppercase);
fruits.forEach(displayFruits);
fruits.forEach(lowercase);
fruits.forEach(displayFruits);
fruits.forEach(capitalize);
fruits.forEach(displayFruits);

// function for converting all the string into Uppercase
function uppercase(element, index, array){
    array[index] = element.toUpperCase();
}

// function for converting all the string into Lowercase
function lowercase(element, index, array){
    array[index] = element.toLowerCase();
}

// function for converting the first letter into uppercase
function capitalize(element, index, array){
    array[index] = element.charAt(0).toUpperCase() + element.slice(1).toLowerCase();
}



// display each element
function displayFruits(fruit){
    console.log(fruit);
}
