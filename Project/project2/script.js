const endDate = "30 March 2026 10:00 PM";
document.getElementById("end-date").innerText = endDate;

const inputs = {
    days: document.getElementById("days"),
    hours: document.getElementById("hours"),
    minutes: document.getElementById("minutes"),
    seconds: document.getElementById("seconds")
};

function clock(){
    const end = new Date(endDate);
    const now = new Date();
    const diff = (end - now) / 1000;

    if(diff < 0) return;

    inputs.days.value = Math.floor(diff / 3600 / 24);
    inputs.hours.value = Math.floor(diff / 3600) % 24;
    inputs.minutes.value = Math.floor(diff / 60) % 60;
    inputs.seconds.value = Math.floor(diff) % 60;
}

clock();
setInterval(clock, 1000);
