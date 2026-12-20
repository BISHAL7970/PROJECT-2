let modeBtn=document.querySelector("#mode");
let body=document.querySelector("body");
let currMode="light";//dark
modeBtn=addEventListener("click",()=>{
    if(currMode=="light"){
        currMode="dark";
        body.classList.add="black";
    }
    else{
        currMode="light";
        body.classList.add="white";

    }
    console.log(currMode);
})