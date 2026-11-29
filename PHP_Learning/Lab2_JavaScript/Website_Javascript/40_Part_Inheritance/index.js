// inheritance = allows a new class to inherit properties and methods 
//               from an existing class (parent -> child)
//               helps with code reusability

// main class
class Animal{

    alive = true;

    eat(){
        console.log(`This ${this.name} is eating`)
    }
    sleep(){
        console.log(`This ${this.name} is sleeping`)
    }
}

// delivered classes
class Rabbit extends Animal{
    name = "rabbit";

    run(){
        console.log(`This ${this.name} is running.`);
    }
}

class Fish extends Animal{
    name = "fish";

    swim(){
        console.log(`This ${this.name} is swimming.`);
    }
}

class Hawk extends Animal{
    name = "hawk";

    fly(){
        console.log(`This ${this.name} is flying.`);
    }
}



const rabbit = new Rabbit();
const fish = new Fish();
const hawk = new Hawk();

// rabbit.alive = false;// if the rabbit has been killed or died

console.log(rabbit.alive);
console.log(rabbit.name);
rabbit.eat();
rabbit.sleep();
rabbit.run();

console.log(fish.alive);
console.log(fish.name);
fish.eat();
fish.sleep();
fish.swim();

console.log(hawk.alive);
console.log(hawk.name);
hawk.eat();
hawk.sleep();
hawk.fly();