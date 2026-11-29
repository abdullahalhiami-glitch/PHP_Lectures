// String methods = Allow you to manipulate and work with text (strings)

username = "  Abdullah Al-Hiami Design  ";

// // this returns the char at the specific index
// console.log("CharAt:",username.charAt(2));
// console.log("CharAt:",username.charAt(3));

// // it will return the index of a specific char
// console.log('IndexOfChar:',username.indexOf("A"));
// console.log('IndexOfChar:',username.indexOf("i"));

// // last index of the char
// console.log("LastIndexOf:",username.lastIndexOf("i"));
// console.log("LastIndexOf:",username.lastIndexOf("A"));

// // last index of the char
// console.log("Length:",username.length);

//trim method for triming white space
username = username.trim();
console.log("TrimWhiteSpace:",username);

// //toUpperCase method
// username = username.toUpperCase();
// console.log("UpperCase:",username);

// //toLowerCase method
// username = username.toLowerCase();
// console.log("LowerCase:",username);

// //repeat method it's like A * A strings in python double string by the given number
// username = username.repeat(5);
// console.log("Repeat:",username);

//startsWith method returns true or false
// username = username.startsWith("5");
// console.log("StartsWith:",username);
let username2 = username.startsWith(" ");
console.log("StartsWith:",username2);

//endsWith method returns true or false
let username3 = username.endsWith("n");
console.log("EndssWith:",username3);

if(username2){
    console.log("Your username can't begin with ' ' ");
}
else{
    console.log(`Your username is ${username}`);
}

//Include method returns true or false
let username4 = username.includes(" ");
console.log("Include:",username4);

if(username4){
    console.log(`Your username can't include ' ' `);
}
else{
    console.log(`Your username is ${username}`);
}



// This is for the phonenumber 
let phoneNumber = "123-456-7890";
console.log('Before replacing all \'-\'',phoneNumber)

//replacing all the same characters by chocing another character to replace it
phoneNumber = phoneNumber.replaceAll("-", "");
console.log('After replacing all \'-\'',phoneNumber)

// //replacing all the same characters by chocing another character to replace it
// phoneNumber = phoneNumber.replaceAll("-", "/");
// console.log('After replacing all \'-\'',phoneNumber)

// //padding characters by a given length for the string and a character for the padding it's like pad this string until the given length
// phoneNumber = phoneNumber.padStart(15, "0");
// console.log('After replacing all \'-\'',phoneNumber)

//padding characters by a given length for the string and a character for the padding it's like pad this string until the given length
phoneNumber = phoneNumber.padEnd(15, "0");
console.log('After replacing all \'-\'',phoneNumber)






