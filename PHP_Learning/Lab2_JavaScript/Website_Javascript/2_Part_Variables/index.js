//variable: A container that stores a value.
    //It Behaves as if it was the value it contains.

// let declaration let x;
// let assignement let x = 200;

let x;
x=100;
console.log(x);

let y = 678;
console.log(y);

let studentId = 123459;
let studentGPA = 3.6;
let studentFee= 8000.57;

console.log(`Student Id is ${studentId} `);
console.log(typeof studentId);

console.log(`Student gpa is ${studentGPA} `);
console.log(typeof studentGPA);
console.log(`Student Id is $ ${studentFee} `);
console.log(typeof studentFee);

let myFirstName = "Abdullah";
let myMiddleName = "Mohammed";
let myLastName = "Al-Hiami";

console.log(`My first name is ${myFirstName}`)
console.log(`My middle name is ${myMiddleName}`)
console.log(`My last name is ${myLastName}`)
console.log(`My full name is ${myFirstName} ${myMiddleName} ${myLastName}`)

console.log(typeof myFirstName)
console.log(typeof myMiddleName)
console.log(typeof myLastName)

let online = true;
let abdullahIsAtWork= true;
let myfriend = false;

console.log(`IS Ali onlie: ${online}`);
console.log(`IS Abdullah at work: ${abdullahIsAtWork}`);
console.log(`IS My friend here: ${myfriend}`);

myFullName = "Abdullah Al-Hiami Design";
age = 24;
isStudent = false;

document.getElementById("myName").textContent = `My full name is ${myFullName}`;
document.getElementById("pAge").textContent = `My age is ${age}`;
document.getElementById("isStudent").textContent = `Enrolled: ${isStudent}`;
