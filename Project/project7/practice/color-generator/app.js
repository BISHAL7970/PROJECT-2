let btn=document.querySelector("button");
let d=document.querySelector("body");
btn.addEventListener("click",function(){
    console.log("button was clicked");
    let h3=document.querySelector("h3");
    let randomColor=getColor();
    h3.innerText=getColor();
    d.style.backgroundColor=getColor();
});
function getColor(){
    let red=Math.floor(Math.random()*255);
    let green=Math.floor(Math.random()*255);
    let blue=Math.floor(Math.random()*255);
    let color=`rgb(${red},${green},${blue})`;
    return color;
}