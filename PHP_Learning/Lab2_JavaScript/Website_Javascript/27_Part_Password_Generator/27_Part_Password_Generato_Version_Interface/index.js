// Rondam Password Generator

const passwordLength = document.getElementById("passwordLength");

const includeLowercase = document.getElementById("includeLowercase");

const includeUppercase = document.getElementById("includeUppercase");

const includeNumbers = document.getElementById("includeNumbers");

const includeSymbols = document.getElementById("includeSymbols");

const button = document.getElementById("MyButton");

const result = document.getElementById("result");
const Password = document.getElementById("Password");


// console.log(`Generated password is: ${password}`);




// console.log(includeUppercase.checked)
function submit1(){
    const lowercaseChars = "abcdefghijklmnopqrstuvwxyz";
    const uppercaseChars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const numberChars = "0123456789";
    const symbolChars = "!@#$%^&*()_+=-<>?|/";

    let allowedChars = "";
    let password = "";
    let length = Number(passwordLength.value);

    
    if(length <= 0){
        result.textContent = `(password length must be at least 1)`;
    }
    else{
        
        if(!includeLowercase.checked && !includeUppercase.checked && !includeNumbers.checked && !includeSymbols.checked){
            result.textContent = `(At least one set of charactes needs to be set)`;
        }
        else{
            if(includeLowercase.checked){
                allowedChars += lowercaseChars;
            }
            if(includeUppercase.checked){
                allowedChars += uppercaseChars;
            }
            if(includeNumbers.checked){
                allowedChars += numberChars;
            }
            if(includeSymbols.checked){
                allowedChars += symbolChars;
            }
           
            for(let i = 0; i < length; i++){
                const randomIndex = Math.floor(Math.random() * allowedChars.length);
                password += allowedChars[randomIndex];
            }
            result.textContent = `Generated password is:`;
            Password.textContent = `${password}`;
        }
    }
    
}