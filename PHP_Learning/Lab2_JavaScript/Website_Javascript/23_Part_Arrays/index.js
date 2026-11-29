// array = a variable like structure that can hold 
//         more than 1 value

// declaring an array
let fruits = ["apple", "orange", "banana", "coconut" ];

// updating items in the array
fruits[1] = "mango"; 

// to add an item to the last index of an array
fruits.push("strawbarry");
// to delete the last element in the array
fruits.pop();
// to add an item to the begnning index of an array
fruits.unshift("strawbarry");
// to delete the last element in the array
fruits.shift();

// to get the length of an array 
let numOfFruits = fruits.length;
console.log("Length of the array is ", numOfFruits);

// to get the index of an existing element if it not exist in the array it will return -1
let index = fruits.indexOf("banana");
console.log(`Index of the element ${fruits[2]}`, index);

// // using for loop to print the array 
// for(let i = 0; i < numOfFruits; i++){
//   console.log(fruits[i])  
// }

// using for loop to print the array with 2 steps
// for(let i = 0; i < numOfFruits; i += 2){
//   console.log(fruits[i])  
// }

// reversed array printing but there is one problem the first element is undefined which we must subtract numOfFruits by 1
// for(let i = numOfFruits; i >= 0; i--){
//   console.log(fruits[i])
// }
// for(let i = numOfFruits - 1 ; i >= 0; i--){
//   console.log(fruits[i])
// }

// another way for printing using for loop 
for ( let fruit of fruits){
  console.log(fruit);
}

// sorting the array in alphabets
// fruits.sort();

// sorting the array in alphabets in reverse
fruits.sort().reverse();

console.log(fruits);

