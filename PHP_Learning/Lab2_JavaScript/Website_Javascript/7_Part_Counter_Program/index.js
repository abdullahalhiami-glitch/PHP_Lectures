//Counter Program

const decreaseBtn = document.getElementById("decreaseBtn");
const resetBtn = document.getElementById("resetBtn");
const increaseBtn = document.getElementById("increaseBtn");
const counterLabel = document.getElementById("counterLabel");

let counter = 0;
// and remember this it's onclick not onlick 
increaseBtn.onclick = function(){
    counter++;
    counterLabel.textContent = counter;
}

decreaseBtn.onclick = function(){
    counter--;
    counterLabel.textContent = counter;
}

resetBtn.onclick = function(){
    counter = 0;
    counterLabel.textContent = counter;
}