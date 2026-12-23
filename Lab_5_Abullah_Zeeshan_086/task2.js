let density = "High";
let emergency = true;

if (emergency == true) {
    console.log("Emergency detected Green light immediately");
    console.log("Green light duration 90 seconds");
}
else if (density == "High") {
    console.log("Green light duration 60 seconds");
}
else if (density == "Medium") {
    console.log("Green light duration 40 seconds");
}
else if (density == "Low") {
    console.log("Green light duration 20 seconds");
}
else {
    console.log("Invalid traffic density!");
}