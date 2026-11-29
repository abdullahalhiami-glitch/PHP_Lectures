// this = reference to the object where THIS is used
//        (the object depends on the immediate context)
//        person.name = this name
// this is used in methods of objects to refer to the current object
// this can be used in constructor functions to refer to the current object being created
// this can be used in event handlers to refer to the element that triggered the event
// this can be used in global scope to refer to the global object (window in browsers)

////////////////////////////////////////////
// Example 1: Using this in an object method

// const person1 = {
//     name: "Spongebob",
//     favoriteFood: "Krabby Patty", // hamburger
//     sayHello: function() {
//         console.log(`Hello, my name is ${this.name} and I love ${this.favoriteFood}!`);
//     },
//     eating: function() {
//         console.log(`${this.name} is eating ${this.favoriteFood}.`);
//     }
// }

// person1.sayHello(); // Hello, my name is Spongebob and I love Krabby Patty!
// person1.eating(); // Spongebob is eating Krabby Patty.

// const person2 = {
//     name: "Patrick",
//     favoriteFood: "Chicken and Waffles", // hamburger
//     sayHello: function() {
//         console.log(`Hello, my name is ${this.name} and I love ${this.favoriteFood}!`);
//     },
//     eating: function() {
//         console.log(`${this.name} is eating ${this.favoriteFood}.`);
//     },
//     eatingArrow: () => {
//         console.log(`${this.name} is eating ${this.favoriteFood}.`); // In arrow functions, this does not refer to the object, but to the surrounding scope (global in this case)
//     }
// }

// person2.sayHello(); // Hello, my name is Patrick and I love Chicken and Waffles!
// person2.eating(); // Patrick is eating Chicken and Waffles.
// person2.eatingArrow(); // (This will log an error because this refers to the global object)

////////////////////////////////////////////
// Example 2: Using this out side 

console.log(this); // In global scope, this refers to the global object (window in browsers)

