function openLogin() {
    document.getElementById("loginModal").style.display = "block";
}

function openRegister() {
    document.getElementById("registerModal").style.display = "block";
}

function closeModal() {
    document.getElementById("loginModal").style.display = "none";
    document.getElementById("registerModal").style.display = "none";
}

// Close modal on outside click
window.onclick = function(event) {
    if (event.target.className === "modal") {
        closeModal();
    }
};

// Navbar color change on scroll
window.addEventListener("scroll", function(){
    document.querySelector(".navbar").style.background = "#1a252f";
});






window.addEventListener('load', function() {
        const progressBar = document.querySelector('.progress-bar-fill');
        if(progressBar) {
            const width = progressBar.style.width;
            progressBar.style.width = '0%';
            setTimeout(() => {
                progressBar.style.width = width;
            }, 100);
        }
    });
    
    function downloadInvoice() {
        alert('Invoice download feature coming soon!');
    }