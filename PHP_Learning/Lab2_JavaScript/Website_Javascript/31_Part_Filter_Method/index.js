// .filter() = creates a new array by filtering 
//             out elements


////////////////////////////////////////
// first example

// let numbers = [1 , 2, 3, 4, 5, 6, 7, 8, 9];

// // using the .filter() method it will filter out all the numbers in the numbers array to see if they are even then it returns all the even numbers

// // using the .filter() method with an anonymous function
// // let evenNumbers = numbers.filter(function(element){
// //     return element % 2 === 0;
// // });

// let evenNumbers = numbers.filter(isEven);
// let oddNumbers = numbers.filter(isOdd);

// console.log(evenNumbers);
// console.log(oddNumbers);

// function isEven(element){
//     return element % 2 === 0;
// }

// function isOdd(element){
//     return element % 2 !== 0;
// }

////////////////////////////////////////
// second example

// const ages = [16, 17, 18, 18, 19, 20, 50];
// const adults = ages.filter(isAdult);
// const minors = ages.filter(isMinor);

// console.log(adults);
// console.log(minors);

// function isAdult(element){
//     return element >= 18;
// }

// function isMinor(element){
//     return element < 18;
// }

////////////////////////////////////////
// third example

const words = ["apple", "banana", "grape", "strawberry", "kiwi", "blueberry", "peach",  "watermelon", "orange", "mango", "pomegranate", "papaya", "pear", "plum", "raspberry", "blackberry", "coconut", "avocado", "fig", "guava"];

const shortWords = words.filter(getShortWords);
const longwords = words.filter(getLongWords);

console.log(shortWords);
console.log(longwords);


function getShortWords(element){
    return element.length <= 6;
}

function getLongWords(element){
    return element.length > 6;
}
