// String slice = Creating a substring 
                // from a portion of another string

//                 string.slice(start, end) 

const fullName = "Abdullah Al-Hiami Design";
const fullNameLength = fullName.length;
console.log(fullNameLength);

// now here is the slicing by index
// this is exclusive because the end index can't be included 
let firstName = fullName.slice(0,7);
console.log(firstName);

// but here we gave it the index 8 as the end index to show the firstName
let firstName1 = fullName.slice(0,8);
console.log(`This is the slice by the Normal indexing`,firstName1);

// Another Dynamic way 
let firstName2 = fullName.slice(0,fullName.indexOf(" "));
console.log(`This is the slice by the method indexOf`,firstName2);

// here we gave it the index 17 as the end index to show the firstName
let lastName = fullName.slice(9,17);
console.log(lastName);

// here we gave it the index 8 as the end index to show the firstName
let lastName1 = fullName.slice(9, fullName.length);
console.log(lastName1);

// Another way
let lastName2 = fullName.slice(9);
console.log(lastName2);

// Another way + 1 here is to increment the index by 1 so it doesn't include the whiteSpace
let lastName3 = fullName.slice(fullName.indexOf(" ") + 1);
console.log(lastName3);

// getting the first and the last characters in my fullName
let firstChar = fullName.slice(0, 1);
// by decreasing the nagetive -2, -3 and so on this will get you the string from the last index
let lastChar = fullName.slice(-1);
console.log(`First Character is ${firstChar}`);
console.log(`Last Character is ${lastChar}`);










