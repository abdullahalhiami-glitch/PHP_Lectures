//How to accept some user input

//1. Easy way = window prompt 
//2. Professional Way = HTML TextBox

//First method
// let username;
// username = window.prompt("What's your username? ");
// document.getElementById("myName").textContent = username;
// console.log(username);


let username;

document.getElementById("submit").onclick = function() {
        
        username = document.getElementById("myText").value;

        document.getElementById("myH1").textContent = `Hello user ${username}`;
        // console.log(username);
}