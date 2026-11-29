// If statement = if a condition is true, execute some code
                // if not, do something else

let age;

document.getElementById("mySumit").onclick = function(){
    age = document.getElementById("myAge").value;
    age = Number(age);
    // console.log(age, typeof age);

    if(age >= 100){
        document.getElementById("myOutput").textContent = `You are too old to enter this website!`
    }
    else if(age >= 18){
        document.getElementById("myOutput").textContent = `You are old enough to enter this website!`
    }
    else if(age == 0){
        document.getElementById("myOutput").textContent = `Your age can't be blew zero.`
    }
    else if(age < 0){
        document.getElementById("myOutput").textContent = `You can't enter the site, you were just born.`
    }
    else{
        document.getElementById("myOutput").textContent = `You must be 18+ to enter this website!`
    }
  
}