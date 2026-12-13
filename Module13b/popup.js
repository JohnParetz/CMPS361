document.addEventListener("DOMContentLoaded", () => {

    const panel = document.getElementById("chat-panel");
    const launcher = document.getElementById("chat-launcher");
    const closeButton = document.getElementById("chat-close");
    const userInput = document.getElementById("user-input");

    // Open chatbot
    function openChat() {

        clearTimeout(popupTimer);

        panel.classList.remove("closing");

        panel.hidden = false;
        launcher.hidden = true;

        launcher.setAttribute("aria-expanded", "true");
    }

    // Close chatbot with animation
    function closeChat() {

        if (panel.classList.contains("closing")) {
            return;
        }

        panel.classList.add("closing");
    }

    // Hide chatbot after closing animation finishes
    panel.addEventListener("animationend", event => {

        if (event.target !== panel ||
            event.animationName !== "slideOut" ||
            !panel.classList.contains("closing")) {
            return;
        }

        panel.hidden = true;
        panel.classList.remove("closing");

        launcher.hidden = false;

        launcher.setAttribute("aria-expanded", "false");

        launcher.focus();
    });

    // Automatically open after 10 seconds
    const popupTimer = setTimeout(openChat, 10000);

    // Manually reopen chatbot
    launcher.addEventListener("click", () => {
        openChat();
        userInput.focus();
    });

    // Close chatbot
    closeButton.addEventListener("click", closeChat);

    // Open chatbot when a category is selected
    document.addEventListener("openChat", openChat);

});