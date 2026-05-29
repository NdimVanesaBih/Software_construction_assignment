setInterval(() => {
    const countdowns = document.querySelectorAll("[data-deadline]");

    countdowns.forEach((countdown) => {
        const deadlineStr = countdown.getAttribute("data-deadline");
        
        if(!deadlineStr) return;

        const deadline = new Date(deadlineStr).getTime();
        const now = new Date().getTime();
        const distance = deadline - now;

        if(distance <= 0){
            countdown.innerHTML = "TIME UP!";
            countdown.style.color = "red";
            countdown.style.fontWeight = "bold";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        countdown.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    });
}, 1000);