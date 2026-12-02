const icons = [
  "images/java.png",
  "images/cisco.png",
  "images/ts.svg",
  "images/js.jpg",
];

let current = 0;
const handIcon = document.getElementById("hand-icon");

setInterval(() => {
  handIcon.style.opacity = "0";

  setTimeout(() => {
    current = (current + 1) % icons.length;
    handIcon.src = icons[current];
    handIcon.style.opacity = "1";
  }, 600);

}, 2500);