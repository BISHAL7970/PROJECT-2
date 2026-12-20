let gameSeq = [];
let userSeq = [];
let level = 0;
let started = false;
let btn = ["red", "green", "yellow", "purple"];

let startBtn = document.querySelector("#start");
let h2 = document.querySelector("h2");

startBtn.addEventListener("click", function () {
    if (started == false) {
        started = true;
        console.log("game started");
        levelUp();
    }
});

function gameFlash(btnElement) {
    btnElement.classList.add("flash");
    setTimeout(function () {
        btnElement.classList.remove("flash");
    }, 300);
}

function userFlash(btnElement) {
    btnElement.classList.add("userflash");
    setTimeout(function () {
        btnElement.classList.remove("userflash");
    }, 300);
}

function levelUp() {
    level++;
    h2.innerText = `Level ${level}`;
    let rndmIdx = Math.floor(Math.random() * btn.length); // ✅ fixed
    let rndmClr = btn[rndmIdx];
    let rndmBtn = document.querySelector(`.${rndmClr}`);
    gameFlash(rndmBtn);
}

function pressBtn(e) {
    let btnElement = e.target;
    let btnClr = btnElement.getAttribute("class").split(" ")[1]; // ✅ fixed
    console.log(btnClr);

    userFlash(btnElement);
    userSeq.push(btnClr);
    console.log(userSeq);
}

let allBtn = document.querySelectorAll(".btn");
for (let b of allBtn) {
    b.addEventListener("click", pressBtn);
}
