
let heading = document.querySelector("h2");
console.log(heading.tagName);

let description = document.getElementById("desc");
let text = description.innerText;
description.innerText = text + " Updated using innerText";

let skills = document.getElementById("skills");
skills.innerHTML = "<ul><li>JavaScript</li><li>Python</li></ul>";

let paragraph = document.createElement("p");
paragraph.textContent = "This is <b>bold</b> text.";
document.body.appendChild(paragraph);

