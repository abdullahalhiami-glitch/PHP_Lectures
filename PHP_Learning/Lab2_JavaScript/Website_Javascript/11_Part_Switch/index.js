// Switch is for multi conditions instead of using if
// Switch can be an efficient replacement to many else if statements

let day = 3;

//with if statement

// if(day == 1){
//     console.log(`${day}: Today is Sunday.`);
// }
// else if(day == 2){
//     console.log(`${day}: Today is Monday.`);
// }
// else if(day == 3){
//     console.log(`${day}: Today is Tuesday.`);
// }
// else if(day == 4){
//     console.log(`${day}: Today is Wednesday.`);
// }
// else if(day == 5){
//     console.log(`${day}: Today is Thursday.`);
// }
// else if(day == 6){
//     console.log(`${day}: Today is Friday.`);
// }
// else if(day == 7){
//     console.log(`${day}: Today is Saturday.`);
// }
// else{
//     console.log(`Today, can't be a day unlucky you are! ${day}`);
// }

//switch statement with the keyword break

switch(day){
    case 1:
        console.log(`${day}: Today is Sunday.`);
        break;
    case 2:
        console.log(`${day}: Today is Monday.`);
        break;
    case 3:
        console.log(`${day}: Today is Tuesday.`);
        break;
    case 4:
        console.log(`${day}: Today is Wednesday.`);
        break;
    case 5:
        console.log(`${day}: Today is Thursday.`);
        break;
    case 6:
        console.log(`${day}: Today is Friday.`);
        break;
    case 7:
        console.log(`${day}: Today is Saturday.`);
        break;
    default:
        console.log(`Today, can't be a day unlucky you are! ${day}`);
}

//switch statement without the keyword break
//it will continue the case until it finishes all of the cases
// switch(day){
//     case 1:
//         console.log(`${day}: Today is Sunday.`);
//     case 2:
//         console.log(`${day}: Today is Monday.`);
//     case 3:
//         console.log(`${day}: Today is Tuesday.`);
//     case 4:
//         console.log(`${day}: Today is Wednesday.`);
//     case 5:
//         console.log(`${day}: Today is Thursday.`);
//     case 6:
//         console.log(`${day}: Today is Friday.`);
//     case 7:
//         console.log(`${day}: Today is Saturday.`);
//     default:
//         console.log(`Today, can't be a day unlucky you are! ${day}`);
// }

let scoreGrade = 90;
let letterGrade;

switch(true){
    case scoreGrade >= 90:
        letterGrade = "A";
        break;
    case scoreGrade >= 80:
        letterGrade = "B";
        break;
    case scoreGrade >= 70:
        letterGrade = "C";
        break;
    case scoreGrade >= 60:
        letterGrade = "D";
        break;
    default:
        letterGrade = "F";
}

console.log(`Your Grade is ${scoreGrade} and\nScore Grade is ${letterGrade}`);