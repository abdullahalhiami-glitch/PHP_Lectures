//constructor = special method for defining the 
//              properties and methods of an object. 
//              It is called when an object is created and is used to initialize the properties of the object. The constructor function is defined using the function keyword and is called with the new keyword. The this keyword is used to refer to the current object being created.

//Example 1
function Car(make, model, year, color) {
    this.make = make;
    this.model = model;
    this.year = year;
    this.color = color;
    this.getCarInfo = function() {
        return `${this.make} ${this.model} (${this.year}) - ${this.color}`;
    };
    this.drive = function() {
        console.log(`You are driving a ${this.make} ${this.model}.`);
    }
}

const Car1 = new Car("Toyota", "Camry", 2020, "Red");
const Car2 = new Car("Honda", "Civic", 2019, "Blue");
const Car3 = new Car("Ford", "Mustang", 2021, "Black");


Car1.drive(); // Output: You are driving a Toyota Camry.
Car2.drive(); // Output: You are driving a Honda Civic.
Car3.drive(); // Output: You are driving a Ford Mustang.

Car1.color = "Green";
console.log(Car1.getCarInfo()); // Output: Toyota Camry (2020) - Green

const Car4 = new Car("Tesla", "Model 3", 2022, "White");
console.log(Car4.getCarInfo()); // Output: Tesla Model 3 (2022) - White


// console.log(Car1.make); // Output: Toyota
// console.log(Car1.model); // Output: Camry
// console.log(Car1.year); // Output: 2020
// console.log(Car1.color); // Output: Red
// console.log(Car1.getCarInfo()); // Output: Toyota Camry (2020) - Red
// console.log(Car2.make); // Output: Honda
// console.log(Car2.model); // Output: Civic
// console.log(Car2.year); // Output: 2019
// console.log(Car2.color); // Output: Blue
// console.log(Car2.getCarInfo()); // Output: Honda Civic (2019) - Blue
// console.log(Car3.make); // Output: Ford
// console.log(Car3.model); // Output: Mustang
// console.log(Car3.year); // Output: 2021
// console.log(Car3.color); // Output: Black
// console.log(Car3.getCarInfo()); // Output: Ford Mustang (2021) - Black
