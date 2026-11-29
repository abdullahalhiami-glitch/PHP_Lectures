// object = A collection of related properties and/or methods.
//         Can represent real world objects (people, places, things) or abstract concepts (dates, colors, etc).
//         object = {key : value,
//                   function()}

const person1 = {
    firstName: "Spongebob",
    lastName: "Squarepants",
    age: 35,
    eyeColor: "Blue",
    isMarried: false,
    isEmployed: true,
    hobbies: ["Karate", "Jellyfishing", "Cooking"],
    sayHello: function() {
        console.log("Hello, I'm " + this.firstName + " " + this.lastName + "!");
    },
    sayHelloNormal: function() {
        console.log("Hello, I'm Spongebob Squarepants!");
    },
    eating: function(food) {console.log("Yummy, I'm eating " + food + "!");}
}

// console.log(person1.firstName);
// console.log(person1["lastName"]);
// console.log(person1.age);
// console.log(person1.eyeColor);
// console.log(person1.isMarried);
// console.log(person1.isEmployed);
// console.log(person1.hobbies);

const person2 = {
    firstName: "Patrick",
    lastName: "Star",
    age: 40,
    eyeColor: "Green",
    isMarried: true,
    isEmployed: false,
    hobbies: ["Krabby Patty", "Scuba Diving", "Sleeping", "Watching TV"],
    sayHello: function() {
        console.log("Hello, I'm " + this.firstName + " " + this.lastName + "!");
    },
    sayHelloArrow: ()=>console.log("Hello, I'm Patrick Star!"),
    eating: function(food) {console.log("Yummy, I'm eating " + food + "!");}
}

// console.log(person2.firstName);
// console.log(person2["lastName"]);
// console.log(person2.age);
// console.log(person2.eyeColor);
// console.log(person2.isMarried);
// console.log(person2.isEmployed);
// console.log(person2.hobbies);
person1.sayHello();
person1.sayHelloNormal();
person1.eating("Krabby Patty");

person2.sayHello();
person2.sayHelloArrow();
person2.eating("Ice Cream");