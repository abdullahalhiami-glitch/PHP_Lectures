//     = assignment operator
//    == comparsion operator (compare if the values are equal)
//   === strict equality operator (compare if values && datatype are equal)
//    != inequality operator
//   !== strict inequality operator

// Examlpe

const PI = 3.14159;
// According to javascript when we compare values with the == comparsion operator, we don't care about the datatype of the values and javascript will consider them equal even if the datatype is different, but the solution is the strict equality operator ===

// The comparsion operator
if(PI == "3.14159"){
    console.log("That is Pi")
}
else{
    console.log("That is NOT Pi")
}

// The strict equality operator
if(PI === "3.14159"){
    console.log("That is Pi")
}
else{
    console.log("That is NOT Pi")
}

// The inequality operator
if(PI != "3.14159"){
    console.log("That is NOT Pi")
}
else{
    console.log("That is Pi")
}

// The strict inequality operator
if(PI !== "3.14159"){
    console.log("That is NOT Pi")
}
else{
    console.log("That is Pi")
}