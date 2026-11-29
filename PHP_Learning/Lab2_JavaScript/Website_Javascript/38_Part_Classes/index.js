// class = (ES6 feature) provides a more structured and cleaner way to
//         work with objects compared to traditional constructor functions 
//         ex. static keyword, encapsulation, inheritance

///////////////////////////////////////////////////
// the constructor

// function Product(name, price){
//     this.name = name;
//     this.price = price;

//     this.displayProduct = function(){
//         console.log(`Product: ${this.name}`);
//         console.log(`Price: $${this.price.toFixed(2)}`);
//     }

//     this.calculateTotal = function(salesTax){
//         return this.price + (this.price * salesTax);
//     }
// }

// const salesTax = 0.05;

// const product1 = new Product("Shirt", 19.19);
// const product2 = new Product("Pants", 20.50);
// const product3 = new Product("Underwear", 100.00);

// product1.displayProduct();
// let TotalPrice = product1.calculateTotal(salesTax);
// console.log(`The product (with tax): $${TotalPrice.toFixed(2)}`);

/////////////////////////////////////////////////////
// converting the constructor to a class

class Product{
    constructor(name, price){
        this.name = name;
        this.price = price;
    }

    displayProduct(){
        console.log(`Product: ${this.name}`);
        console.log(`Price: $${this.price.toFixed(2)}`);
    }

    calculatePrice(salesTax){
        return this.price + (this.price * salesTax);
    }
}

const salesTax = 0.05;

const product1 = new Product("Shirt", 19.99);
const product2 = new Product("Pants", 25.25);
const product3 = new Product("Underwear", 100.00);

const totalPrice1 = product1.calculatePrice(salesTax);
const totalPrice2 = product2.calculatePrice(salesTax);
const totalPrice3 = product3.calculatePrice(salesTax);

product1.displayProduct();
console.log(`The total Price (with tax): $${totalPrice1.toFixed(2)}`);
console.log('');
product2.displayProduct();
console.log(`The total Price (with tax): $${totalPrice2.toFixed(2)}`);
console.log('');
product3.displayProduct();
console.log(`The total Price (with tax): $${totalPrice3.toFixed(2)}`);