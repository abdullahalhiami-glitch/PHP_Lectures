// getter = special method that makes a property readable
// setter = special method that makes a property writeable

// validate and modify a value when reading/writing a property


//////////////////////////////////////
// first example class Rectangle

// class Rectangle{

//     constructor(width, height){
//         this.width = width;
//         this.height = height;
//     }

//     // using the '_' underscore means that this is a private variable that can't be accessed from outside the class
//     set width(newWidth){
//         if(newWidth > 0){
//             this._width = newWidth;
//         }
//         else{
//             console.error("Width must be a positive number!");
//         }
//     }

//     set height(newHeight){
//         if(newHeight > 0){
//             this._height = newHeight;
//         }
//         else{
//             console.error("Height must be a positive number!");
//         }
//     }
    

//     get width(){
//         return `${this._width.toFixed(1)}cm`;
//     }
   
//     get height(){
//         return `${this._height.toFixed(1)}cm`;
//     }

//     get area(){
//         return `${this._width * this._height}cm^2`;
//     }
// }

// // this will acheive the condition we made in the setter
// // const rectangle = new Rectangle(-112, "Pizza");
// const rectangle = new Rectangle(112, 10);

// // // because we don't have a getter method
// // console.log(rectangle.width); // undefined 
// // console.log(rectangle.height); // undefined

// // updating values of width and height
// // rectangle.width = 5;
// // rectangle.height = 3;

// // // if we try to update the values with a negative or a string value it will throw an error
// // // and give us our previous values that are set to the constructor
// // rectangle.width = -555;
// // rectangle.height = "Pizza";

// console.log(rectangle.width); 
// console.log(rectangle.height); 
// // we can access the area as if it was a property of the class itself
// console.log(rectangle.area); 

//////////////////////////////////////
// first example class Person

class Person{
    constructor(firstName, lastName, age){
        this.firstName = firstName;
        this.lastName = lastName;
        this.age = age;
    }

    set firstName(newFirsttName){
        if(typeof newFirsttName === "string" && newFirsttName.length > 0){
            this._firstName = newFirsttName;
        }
        else{
            console.error("The FirstName shouldn't be empty or number")
        }
    }
    set lastName(newLasttName){
        if(typeof newLasttName === "string" && newLasttName.length > 0){
            this._lastName = newLasttName;
        }
        else{
            console.error("The LastName shouldn't be empty or number")
        }
    }

    set age(newAge){
        if(typeof newAge === "number" && newAge >= 0){
            this._age = newAge;
        }
        else{
            console.error("The age can't be a negative value")
        }
    }

    get firstName(){
        return this._firstName;
    }

    get lastName(){
        return this._lastName;
    }

    get fullName(){
        return this._firstName + " " + this._lastName;
    }

    get age(){
        return this._age;
    }
}

// for handling errors
// const person = new Person(456, 55, "Sushi")
const person = new Person("Spongebob", "Squarepants", 30)

console.log(person.firstName);
console.log(person.lastName);
console.log(person.fullName);
console.log(person.age);
