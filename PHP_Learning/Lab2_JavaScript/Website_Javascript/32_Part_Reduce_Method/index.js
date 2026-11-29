// .reduce() = reduce the element of an array
//             to a single value (going left-to-right)

/////////////////////////////////////////////
// first example

// const prices = [5, 10, 15, 20, 25, 8, 65, 32];

// const total = prices.reduce(sum);

// console.log(`Your total is $${total}`);

// // function sum(accumulator, element) {
// //     return accumulator + element;
// // }
// function sum(previous, next) {
//     return previous + next;
// }

/////////////////////////////////////////////
// second example

// const grades = [45, 50, 80, 99, 65, 75, 46, 20, 44, 70];

// const maximum = grades.reduce(max);
// const minimum = grades.reduce(min);

// console.log(`The maximum grade is ${maximum}`);
// console.log(`The minimum grade is ${minimum}`);

// // function max(accumulator, element) {
// //     if (accumulator > element) {
// //         return accumulator;
// //     } else {
// //         return element;
// //     }
// // }

// // function min(accumulator, element) {
// //     if (accumulator < element) {
// //         return accumulator;
// //     } else {
// //         return element;
// //     }
// // }

// function max(previous, next) {
//     return Math.max(previous, next);
// }
// function min(previous, next) {
//     return Math.min(previous, next);
// }

/////////////////////////////////////////////
// third example

const pricesString = ["$48", "$19", "$34", "$100", "$65", "$8", "$32"];
const prices = pricesString.map(formatPriceString);
const total = prices.reduce(sum);

console.log(`Your total is $${total}`);

function formatPriceString(element){
    return Number(element.slice(1));
}

function sum(previous, next) {
    return previous + next;
}