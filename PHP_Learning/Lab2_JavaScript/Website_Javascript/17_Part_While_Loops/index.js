// While loop = repeat some code WHILE the condition is true

// let username = "";

//// an example with if statment
// if(username === ""){
//     console.log("Please, enter your username!")
// }
// else{
//     console.log(`Hello ${username}!`)
// }

///////////////////////////////////////////////////////
// infinite while loop
// while(username === ""){
//     console.log("Please, enter your username!")
// }
//console.log(`Hello ${username}!`)

///////////////////////////////////////////////////////
// with a breaking condition
// this code can become really fucking annoying with the window pop up that is set until the user input his username
// because here if we press cancel on the pop up window the username will be null

// while(username === ""){
//     username = window.prompt("Enter your name: ")
// }
// console.log(`Hello ${username}!`)

///////////////////////////////////////////////////////
// and this one is more annoying then the previous version
//but here the user can't escape unless the user types the username
// while(username === "" || username === null){
//     username = window.prompt("Enter your name: ")
// }
// console.log(`Hello ${username}!`)

///////////////////////////////////////////////////////
// the undefined while loop is when we give is undefined variables for the condition
// let username;
// while(username === "" || username === null){
//     username = window.prompt("Enter your name: ")
// }
// console.log(`Hello ${username}!`)

///////////////////////////////////////////////////////
// here is the do while loop
// we don't need to assign the value here
// let userName;

// do {
//   username = window.prompt("Enter your name: ");
// } while (username === "" || username === null);
// console.log(`Hello ${username}!`);

///////////////////////////////////////////////////////
// Another example
// let loggedIn = false;
// let username;
// let password;

// while(!loggedIn){
//     username = window.prompt(`Enter Your Username: `);
//     password = window.prompt(`Enter Your Password: `);

//     if(username === "myUsername" && password === "myPassword"){
//         loggedIn = true;
//         console.log(`Logged In Successfully.`);
//     }
//     else{
//         console.log(`Invalid Credentials! Please try again.`);
//     }
// }
///////////////////////////////////////////////////////
// Another example with the do while
let loggedIn = true;
let username;
let password;

do{
    username = window.prompt(`Enter Your Username: `);
    password = window.prompt(`Enter Your Password: `);

    if(username === "myUsername" && password === "myPassword"){
        loggedIn = true;
        console.log(`Logged In Successfully.`);
    }
    else{
        console.log(`Invalid Credentials! Please try again.`);
    }
}while(!loggedIn)
