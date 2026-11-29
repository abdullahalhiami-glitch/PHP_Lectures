// If statement = if a condition is true, execute some code
                // if not, do something else
// let age;

// document.getElementById("mySumit").onclick = function(){
//     age = document.getElementById("myAge").value;
//     age = Number(age);
//     // console.log(age, typeof age);

//     if(age >= 100){
//         document.getElementById("myOutput").textContent = `You are too old to enter this website!`
//     }
//     else if(age >= 18){
//         document.getElementById("myOutput").textContent = `You are old enough to enter this website!`
//     }
//     else if(age == 0){
//         document.getElementById("myOutput").textContent = `Your age can't be blew zero.`
//     }
//     else if(age < 0){
//         document.getElementById("myOutput").textContent = `You can't enter the site, you were just born.`
//     }
//     else{
//         document.getElementById("myOutput").textContent = `You must be 18+ to enter this website!`
//     }
  
// }




// Ternary operator = a shortcut to if() and else if() statement
        //helps to assign a variable based on a condition
    // Condition ? CodeIfTrue : CodeIfFalse

//age program
// let age = 18;
// let message = age >= 18 ? `You are an adult` : `You are a minor`;
// console.log(message, `Your age is ${age}`);

//time greeting program
// let time = 10;
// let greetingClock = time > 12 ? "Good AfterNoon" : "Good Morining!";
// console.log(greetingClock);

//Student program
// let isStudent = true;
// let checkStudent = isStudent ? "You are a student!" : "You aren't a student!";
// console.log(checkStudent);

//purchase discount program if the price more than $100
let purchaseAmount = 185;
let discount = purchaseAmount >= 100 ? 10 : 0;
console.log(`You're total price is $${purchaseAmount - purchaseAmount * discount/100}`)