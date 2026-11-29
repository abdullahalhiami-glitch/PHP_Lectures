// If statement = if a condition is true, execute some code
                // if not, do something else

const myText = document.getElementById("myText");                
const mySumit = document.getElementById("mySumit");                
const myOutput = document.getElementById("myOutput");                

let age;

mySumit.onclick = function(){
    age = myText.value;
    age = Number(age);
    // console.log(age, typeof age);

    if(age >= 100){
        myOutput.textContent = `You are too old to enter this website!`
    }
    else if(age >= 18){
        myOutput.textContent = `You are old enough to enter this website!`
    }
    else if(age == 0){
        myOutput.textContent = `Your age can't be blew zero.`
    }
    else if(age < 0){
        myOutput.textContent = `You can't enter the site, you were just born.`
    }
    else{
        myOutput.textContent = `You must be 18+ to enter this website!`
    }
  
}