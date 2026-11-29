// Logical Operators = Used to combine and manipulate boolean values 
//                   (Ture or False)
//                   && and
//                   || or
//                   ! not

const temp = -100;

// The and operator
if(temp > 0 && temp <= 30){
    console.log("The weather is GOOD");
}
else{
    console.log("The weather is BAD");
}

// The or operator
if(temp <= 0 || temp > 30){
    console.log("The weather is BAD");
}
else{
    console.log("The weather is GOOD");
}

// The not operator
const isSunny = true;

// with out the not operater
if(isSunny){
    console.log("The weather is SUNNY");
}
else{
    console.log("The weather is CLOUDY");
}

const isSunny1 = false;
// with the not operater
if(!isSunny1){
    console.log("The weather is CLOUDY");
}
else{
    console.log("The weather is SUNNY");
}