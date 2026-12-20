let inpu=document.querySelector("input");
let btn=document.querySelector("button");
let ul=document.querySelector("ul");

btn.addEventListener("click",function(){
    let item=document.createElement("li");
    item.innerText=inpu.value;

    let delBtn=document.createElement("button");
    delBtn.innerText="delete";
    item.appendChild(delBtn); 

    ul.appendChild(item);
    console.log(inpu.value);
    inpu.value="";
    
})
ul.addEventListener("click",function(event){
    if(event.target.nodeName=="BUTTON"){
        let listItem=event.target.parentElement;
        listItem.remove();
    }
})