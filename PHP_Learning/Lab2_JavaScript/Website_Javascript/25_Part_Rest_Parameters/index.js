// rest parameters = (...rest) allow a function work with a variable  
//                   number of arguments by bundling them into an array
//                   spread = expands an array into seperate elements 
//                   rest = bundles seperate elements into an array

//////////////////////////////////////////////
// the rest parameters example one

//this will print all the results as an array in fact it turns all the arguments into an array
function openFridge(...foods){
    console.log(foods);
}

// this will dispaly all items like an array, but every element is seperated alone
function openFridgeAlone(...foods){
    console.log(...foods);
}

// this function will return an array
function getFoods(...foods){
    return foods;
}

const food1 = "pizza";
const food2 = "hamburger";
const food3 = "hotdog";
const food4 = "sushi";
const food5 = "ramen";

openFridge(food1, food2, food3, food4, food5);
openFridgeAlone(food1, food2, food3, food4, food5);

const foods = getFoods(food1, food2, food3, food4, food5);
console.log(foods);

//////////////////////////////////////////////
// the rest parameters example two

// sum all the number using rest parameters
function sum(...numbers){

    let result = 0;
    for(number of numbers){
        result += number;
    }
    return result;
}

// get the Average
function getAverage(...numbers){

    let result = 0;
    for(number of numbers){
        result += number;
    }
    return (result / numbers.length).toFixed(2);
}

let totalSum = sum(1, 2, 3, 4, 5);
console.log(`The Total is $${totalSum}`)

let totalAverage = getAverage(50, 81, 85, 70, 66, 67, 81, 54, 83, 75, 82, 67, 73,);
console.log(`My Second level total grade is ${totalAverage}`)

//////////////////////////////////////////////
// the rest parameters example three

// this combine punch a strings together one example is fullName 
function combineStrings(...strings){
    return strings.join(" ");
}

const fullName = combineStrings("Mr.", "Spongebob", "squarepants", "III");
console.log(fullName)



