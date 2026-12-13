const chatForm = document.getElementById("chat-form");
const userInput = document.getElementById("user-input");
const chatWindow = document.getElementById("chat-window");
const sendButton = document.getElementById("send-button");
const clearButton = document.getElementById("clear-button");
const suggestions = document.querySelectorAll(".suggestion");

const welcomeMessage =
    "Welcome to PC Assist! I can help you with computer " +
    "hardware, performance, temperatures, and common PC problems. " +
    "How can I help you?";

// Display a message in the conversation
function addMessage(message, className) {
    const element = document.createElement("div");

    element.className = className;
    element.textContent = message;

    chatWindow.appendChild(element);
    chatWindow.scrollTop = chatWindow.scrollHeight;

    return element;
}

// Send a question to the PHP backend
async function sendQuestion(question) {

    question = question.trim();

    if (!question || sendButton.disabled) {
        return;
    }

    addMessage(question, "user-message");

    userInput.value = "";
    sendButton.disabled = true;
    clearButton.disabled = true;

    suggestions.forEach(button => {
        button.disabled = true;
    });

    // Display a typing indicator
    const typingIndicator = addMessage(
        "PC Assist is typing...",
        "typing-message"
    );

    try {

        const response = await fetch("chatbot.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                question: question
            })
        });

        const data = await response.json();

        // Remove typing indicator
        typingIndicator.remove();

        // Display chatbot response
        addMessage(
            data.answer || "No response received.",
            "bot-message"
        );

    } catch (error) {

        typingIndicator.remove();

        addMessage(
            "Unable to connect to the chatbot. Please try again.",
            "bot-message"
        );

        console.error(error);

    } finally {

        sendButton.disabled = false;
        clearButton.disabled = false;

        suggestions.forEach(button => {
            button.disabled = false;
        });

        userInput.focus();
    }
}

// Handle form submission
chatForm.addEventListener("submit", event => {
    event.preventDefault();

    sendQuestion(userInput.value);
});

// Handle suggested questions
suggestions.forEach(button => {

    button.addEventListener("click", () => {

        sendQuestion(button.textContent);

    });

});

// Clear conversation
clearButton.addEventListener("click", () => {

    chatWindow.replaceChildren();

    addMessage(welcomeMessage, "bot-message");

    userInput.value = "";
    userInput.focus();

});