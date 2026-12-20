const btnE1=document.querySelector(".btn");
const inputE1=document.getElementById("input");
const copyIconE1=document.querySelector(".fa-copy");
const alertContainerE1=document.querySelector(".alert-container");
btnE1.addEventListener("click",()=>{
    createPassword();
})
copyIconE1.addEventListener("click",()=>{
    copyPassword();
    alertContainerE1.classList.remove("active");
})
function copyPassword(){
    inputE1.select();
    inputE1.setSelectionRange(0,9999);
    navigator.clipboard.writeText(inputE1.value);

}
function createPassword(){
    const chars="0123456789abcdefghijklmnopqrstuvwxyz!@#$%^&*()_+?:{}[]ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const passwordLength=16;
    let password="";
    for (let index = 0; index < passwordLength; index++) {
        const randomNum=Math.floor(Math.random()*chars.length);
        password+=chars[randomNum];
       
        
    }
    inputE1.value=password;
    alertContainerE1.innerText=password+"copied";
}