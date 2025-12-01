// Displays last updated date at bottom of page
const datePara = document.createElement("p");
const today = new Date();
datePara.innerHTML = "Last Updated: " + today.toDateString();
datePara.style.textAlign = "center";
datePara.style.marginTop = "30px";
document.body.appendChild(datePara);
