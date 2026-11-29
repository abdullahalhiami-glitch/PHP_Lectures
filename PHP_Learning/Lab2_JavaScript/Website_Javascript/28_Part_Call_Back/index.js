// call back = a function that is passed as an argument
//             to another function.

//             used to handle asynchronous operations:
//             1. Reading a file
//             2. Network requests
//             3. Interacting with databases

//             "Hey, when you're done, call this next."

////////////////////////////////////////////////////
// first example

// hello(goodbye);
// hello(leave);
// hello(wait);

// // leave(goodbye);
// // leave2(goodbye,goodbye);
// // goodbye();

// // function hello(){
// //     console.log("Hello!")
// // }
// // this will make it last for about 3s
// // function hello(){
// //     setTimeout(function () {
// //         console.log("Hello!");
// //     }, 3000);
// // }

// // using the call back method or way
// function hello(callback){
//     console.log("Hello!");
//     callback();
// }

// // function leave2(callback){
// //     console.log("Leave!");
// //     callback();
// // }
// function leave(){
//     console.log("Leave!");
// }

// // function leave2(callback, callback2){
// //     callback2();
// //     console.log("Leave!");
// //     callback();
// // }

// function wait(){
//     console.log("wait!");
// }

// function goodbye(){
//     console.log("Goodbye!");
// }

////////////////////////////////////////////////////
// second example

sum(displayconsole, 23, 1);
sum(displaypage, 23, 1);

function sum(callback, x, y){
    let result = x + y;
    callback(result);
}

function displayconsole(result){
    console.log(`The result is ${result}`);
}

function displaypage(result){
    document.getElementById("myH1").textContent = `The result is ${result}`;
}
