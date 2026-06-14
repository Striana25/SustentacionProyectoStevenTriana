// assets/js/main.js
document.addEventListener("DOMContentLoaded", function() {
    const toast = document.getElementById("toast");
    if(toast) {
        setTimeout(() => {
            toast.style.display = 'none';
        }, 4000); // Se oculta tras 4 segundos automáticamente
    }
});