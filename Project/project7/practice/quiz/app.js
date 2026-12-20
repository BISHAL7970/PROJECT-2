let idx=["what is your name",
    "where do you live",
    "where from you",
    "what is your hobby"
];

let btn=document.querySelector("button");
let h2=document.querySelector("h2");
btn.addEventListener("click",function(){
    let rndm=Math.floor(Math.random()*idx.length);
    h2.innerText=idx[rndm];
})