
let numbers = [40, 10, 30, 20, 50];

function traverseArray() {
    for (let i = 0; i < numbers.length; i++) {
        console.log(numbers[i]);
    }
}

function searchElement(value) {
    for (let i = 0; i < numbers.length; i++) {
        if (numbers[i] == value) {
            console.log(value + " found");
            return;
        }
    }
    console.log(value + " not found");
}

function sortArray() {
    numbers.sort(function(a, b) {
        return a - b;
    });
    console.log("Sorted Array: " + numbers);
}

function reverseArray() {
    numbers.reverse();
    console.log("Reversed Array: " + numbers);
}

traverseArray();
searchElement(50);
sortArray();
reverseArray();
