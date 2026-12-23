let marks = [35, 72, 95, 48, 60, 85, 25, 78, 90, 55];

console.log("Marks: " + marks);

let total = 0;
let passed = 0;
let failed = 0;
let highest = marks[0];
let lowest = marks[0];

for (let i = 0; i < marks.length; i++) {
    total = total + marks[i];

    if (marks[i] >= 50) {
        passed++;
    }
    else {
        failed++;
    }

    if (marks[i] > highest) {
        highest = marks[i];
    }

    if (marks[i] < lowest) {
        lowest = marks[i];
    }
}

console.log("Total: " + total);
console.log("Average: " + total / marks.length);
console.log("Highest: " + highest);
console.log("Lowest: " + lowest);
console.log("Passed: " + passed);
console.log("Failed: " + failed);

let grades = marks.map(function(mark) {
    if (mark >= 80)
        return "A";
    else if (mark >= 60)
        return "B";
    else if (mark >= 50)
        return "C";
    else
        return "Fail";
});

console.log("Grades: " + grades);

let passedMarks = marks.filter(function(mark) {
    return mark >= 50;
});

console.log("Passed Marks: " + passedMarks);

let ascending = marks.sort(function(a, b) {
    return a - b;
});

console.log("Ascending: " + ascending);

let descending = marks.sort(function(a, b) {
    return b - a;
});

console.log("Descending: " + descending);

let uniqueMarks = [];

for (let i = 0; i < marks.length; i++) {
    if (!uniqueMarks.includes(marks[i])) {
        uniqueMarks.push(marks[i]);
    }
}

console.log("Unique Marks: " + uniqueMarks);

console.log("Is 89 available? " + marks.includes(89));