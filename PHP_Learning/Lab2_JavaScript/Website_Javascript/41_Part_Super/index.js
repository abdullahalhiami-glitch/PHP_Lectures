// super = keyword is used in classes to call the constructor or 
//        access the properties and methods of a parent (superclass)
//        this = this object
//        super = the parent

/////////////////////////////////////////////
// example one

// // main class
// class Animal{

//     alive = true;
//     constructor(){

//     }

//     eat(){
//         console.log(`This ${this.name} is eating`)
//     }
//     sleep(){
//         console.log(`This ${this.name} is sleeping`)
//     }
// }

// // delivered classes or subclasses
// // Uncaught ReferenceError: Must call super constructor in derived class before accessing 'this' or returning from derived constructor
// class Rabbit extends Animal{

//     constructor(name, age, runSpeed){
//         super();
//         this.name = name;
//         this.age = age;
//         this.runSpeed = runSpeed;
//     }

//     run(){
//         console.log(`This ${this.name} is running.`);
//     }
// }

// class Fish extends Animal{

//     constructor(name, age, swimSpeed){
//         super();
//         this.name = name;
//         this.age = age;
//         this.swimSpeed = swimSpeed;
//     }

//     swim(){
//         console.log(`This ${this.name} is swimming.`);
//     }
// }

// class Hawk extends Animal{

//     constructor(name, age, flySpeed){
//         super();
//         this.name = name;
//         this.age = age;
//         this.flySpeed = flySpeed;
//     }

//     fly(){
//         console.log(`This ${this.name} is flying.`);
//     }
// }

// const rabbit = new Rabbit("rabbit", 1, 12);// to be creative use bugsbunny
// const fish = new Fish("fish", 2, 9);
// const hawk = new Hawk("hawk", 3, 55);

// console.log(rabbit.alive);
// console.log(rabbit.name);
// rabbit.eat();
// rabbit.sleep();
// rabbit.run();

// console.log(fish.alive);
// console.log(fish.name);
// fish.eat();
// fish.sleep();
// fish.swim();

// console.log(hawk.alive);
// console.log(hawk.name);
// hawk.eat();
// hawk.sleep();
// hawk.fly();

/////////////////////////////////////////////
// example two
// writing a cleaner code a professional code
// following the rule don't repeat yourself

// main class
class Animal{

    alive = true;
    constructor(name, age){
        this.name = name;
        this.age = age;
    }

    move(speed){
        console.log(`The ${this.name} moves at speed of ${speed}mph`)
    }

    eat(){
        console.log(`This ${this.name} is eating`)
    }
    sleep(){
        console.log(`This ${this.name} is sleeping`)
    }
}

// delivered classes or subclasses
// Uncaught ReferenceError: Must call super constructor in derived class before accessing 'this' or returning from derived constructor
class Rabbit extends Animal{

    constructor(name, age, runSpeed){
        super(name, age);
        this.runSpeed = runSpeed;
    }

    run(){
        console.log(`This ${this.name} can run.`);
        super.move(this.runSpeed);
    }
}

class Fish extends Animal{

    constructor(name, age, swimSpeed){
        super(name, age);
        this.swimSpeed = swimSpeed;
    }

    swim(){
        console.log(`This ${this.name} can swim.`);
        super.move(this.swimSpeed);
    }
}

class Hawk extends Animal{

    constructor(name, age, flySpeed){
        super(name, age);
        this.flySpeed = flySpeed;
    }

    fly(){
        console.log(`This ${this.name} can fly.`);
        super.move(this.flySpeed);
    }
}

const rabbit = new Rabbit("rabbit", 1, 12);// to be creative use bugsbunny
const fish = new Fish("fish", 2, 9);
const hawk = new Hawk("hawk", 3, 55);


// console.log(rabbit.alive);
// console.log(rabbit.name);
// console.log(rabbit.age);
// console.log(rabbit.runSpeed);
console.log(`It has life: ${rabbit.alive},\nits name is ${rabbit.name},\nit's ${rabbit.age} years old,\nand its has a speed of ${rabbit.runSpeed}`);
// rabbit.eat();
// rabbit.sleep();
rabbit.run();

// console.log(fish.alive);
// console.log(fish.name);
// console.log(fish.age);
// console.log(fish.swimSpeed);
console.log(`It has life: ${fish.alive},\nits name is ${fish.name},\nit's ${fish.age} years old,\nand its has a speed of ${fish.swimSpeed}`);
// fish.eat();
// fish.sleep();
fish.swim();

// console.log(hawk.alive);
// console.log(hawk.name);
// console.log(hawk.age);
// console.log(hawk.flySpeed);
console.log(`It has life: ${hawk.alive},\nits name is ${hawk.name},\nit's ${hawk.age} years old,\nand its has a speed of ${hawk.flySpeed}`);
// hawk.eat();
// hawk.sleep();
hawk.fly();
