// const = a variable that can't be changed

// let PI = 3.14159;//we most not let a const variavle to be a normal variable because someone could change that.

// the first way
// const PI = 3.14159;
// let radius;10
// let circumference;

// radius = window.prompt("Enter The Radius Of a circle: ");
// circumference = 2 * PI * radius;

// console.log(`The circumference of your circle is: ${circumference}`);

//second way
const PI = 3.14159;
let radius;
let circumference;

document.getElementById("submit").onclick = function() {
    radius = document.getElementById("myRadius").value;

    radius = Number(radius);
    
    circumference = 2 * PI * radius;
    document.getElementById("myH2").textContent = circumference + "cm";
}
