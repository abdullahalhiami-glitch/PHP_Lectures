// Number guessing game in javascript

/////////////////////////////////////////////////////
//this for guessing a number between 1 to 100
// const minNum = 1;
// const maxNum = 100;
// const answer = Math.floor(Math.random() * (maxNum - minNum) + 1 )

/////////////////////////////////////////////////////
//this for guessing a number between 50 to 100
// we should add the minNum instead of the 1 because if we add 1 the result will be under 50
// const minNum = 50;
// const maxNum = 100;
// const answer = Math.floor(Math.random() * (maxNum - minNum) + minNum )

/////////////////////////////////////////////////////
//here the other way
const minNum = 1;
const maxNum = 100;
const answer = Math.floor(Math.random() * (maxNum - minNum) + minNum);

////////////////////////////////////////////////////
let attempts = 0;
let guess;
let running = true;

while (running) {
    document.getElementById("submit").onclick = function () {
        guess = document.getElementById("myGuessed").value;
        guess = Number(guess);
        console.log(typeof guess, guess);
        if (isNaN(guess)) {
        document.getElementById("myH3").textContent =
            "Please, enter a valid number.";
        } 
        else if (guess > maxNum || guess < minNum) {
        document.getElementById("myH3").textContent =
            "Please, enter a valid number.";
        } 
        else{
            attempts++;
            if (guess < answer) {
            document.getElementById("myH3").textContent =
            "TOO LOW, PLEASR TRY AGAIN.";
            } 
        
            else if (guess > answer) {
            document.getElementById("myH3").textContent =
            "TOO HIGH, PLEASR TRY AGAIN.";
            } 
        
            else {
            document.getElementById("myH3").textContent = `CORRECT ANSWER, THE NUMBER IS ${answer}\nIT TOOK YOU ${attempts} ATTEMPTS TO WIN.`;
            running = false;
            }
        }
    };

    
    
    running = false;
}

console.log(answer);
