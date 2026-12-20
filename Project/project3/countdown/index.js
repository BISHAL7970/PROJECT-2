const Days=document.getElementById("day");
const Hours=document.getElementById("hour");
const Minutes=document.getElementById("minute");
const Seconds=document.getElementById("second");

const targetDate=new Date("November 1 2024 00:00:00").getTime();

function timer(){
    const currentDate=new Date().getTime();
    const distance=targetDate-currentDate;

    const days=Math.floor(distance/1000/60/60/24);
    const hours=Math.floor(distance/1000/60/60)%24;
    const minutes=Math.floor(distance/1000/60)%24;
    const seconds=Math.floor(distance/1000)%60;

    Days.innerHTML=days;
    Hours.innerHtml=hours;
    Minutes.innerHtml=minutes;
    Seconds.innerHtml=seconds;
}
