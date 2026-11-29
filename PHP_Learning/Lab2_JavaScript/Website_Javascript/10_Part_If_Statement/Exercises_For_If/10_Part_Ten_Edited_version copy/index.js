// If statement = if a condition is true, execute some code
                // if not, do something else
//.checked = a property that determinesthe check stat of an
                //HTML checkbox or radio button element



const myCheckBox = document.getElementById("myCheckBox");
const visaCardBtn = document.getElementById("visaCardBtn");
const masterCardBtn = document.getElementById("masterCardBtn");
const payPalBtn = document.getElementById("payPalBtn");

const mySubmit = document.getElementById("mySubmit");
const subResult = document.getElementById("subResult");
const paymentsResult = document.getElementById("paymentsResult");

mySubmit.onclick = function(){
    if(myCheckBox.checked){
        subResult.textContent = `You are subscribed. Thanks`;
    }
    else{
        subResult.textContent = `You are not Subscribed!`;
    }

    if(visaCardBtn.checked){
        paymentsResult.textContent = `You are paying with Visa.`;
    }
    else if(masterCardBtn.checked){
        paymentsResult.textContent = `You are paying with MasterCard.`;
    }
    else if(payPalBtn.checked){
        paymentsResult.textContent = `You are paying with PayPal.`;
    }
    else{
        paymentsResult.textContent = `You didn't select a payment method!`;
    }
}
