// function = A section of a reusable code.
//            Declare code once, use it whenever you want.
//            Call that function to execute that code.

////////////////////////////////////
// this is a function without any arguments or parameters or return value.
function happyBirthday() {
  console.log("Happy Birthday To You.");
  console.log("Happy Birthday To You.");
  console.log("Happy Birthday Dear You.");
  console.log("Happy Birthday To You.");
}
happyBirthday();
console.log("");

////////////////////////////////////
// this is a function with arguments, parameters, but no return value.
function happyBirthday2(username, age) {
  console.log("Happy Birthday To You.");
  console.log("Happy Birthday To You.");
  console.log(`Happy Birthday Dear ${username}.`);
  console.log("Happy Birthday To You.");
  console.log(`Happy Birthday To ${username}.`);
  console.log(`You are ${age} years old.`);
}
happyBirthday2("Abdullah", 24);
console.log("");

////////////////////////////////////
// this is a function with everything return
function add(x, y) {
  let result = x + y;
  return result;
}

function add2(x, y) {
  return x + y;
}
function subtract(x, y) {
  return x - y;
}
function multiply(x, y) {
  return x * y;
}
function divide(x, y) {
  return x / y;
}

// function isEven(number) {
//   if (number % 2 === 0) {
//     return true;
//   } else {
//     return false;
//   }
// }

//another way
function isEven(number) {
    return number % 2 === 0 ? true : false;
}

// is valid email
// function isValidEmail(Email){

//     if(Email.includes("@")){
//         return true;
//     }
//     else{
//         return false;
//     }
// }
//another way
function isValidEmail(Email){
    return Email.includes("@") ? true : false;
}

let addition = add(90, 10);
let addition2 = add("90", "10");
let addition3 = add("90", 10);
console.log(addition);
console.log(addition2);
console.log(addition3);

let addition1 = add2(90, 10);
let addition12 = add2("90", "10");
let addition13 = add2("90", 10);
console.log(addition1);
console.log(addition12);
console.log(addition13);

console.log(isEven(10));

console.log(isValidEmail("Abdullah@Gmail.com"));
console.log(isValidEmail("AbdullahGmail.com"));
