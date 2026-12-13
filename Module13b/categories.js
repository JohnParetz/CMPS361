const categoryCards = document.querySelectorAll(".category-card");
const questionsTitle = document.getElementById("questions-title");
const questionContainer = document.querySelector(".suggestion-buttons");

let latestRequest = 0;

// Format question for display
function formatQuestion(question) {
    return question.charAt(0).toUpperCase() +
           question.slice(1) + "?";
}

// Load questions from selected category
async function loadCategory(category) {

    const requestId = ++latestRequest;

    // Open chatbot
    document.dispatchEvent(new Event("openChat"));

    questionsTitle.textContent = category + " Questions";

    questionContainer.textContent = "Loading questions...";

    try {

        const response = await fetch(
            "getQuestions.php?category=" +
            encodeURIComponent(category)
        );

        if (!response.ok) {
            throw new Error("Unable to load questions.");
        }

        const questions = await response.json();

        // Ignore older requests
        if (requestId !== latestRequest) {
            return;
        }

        questionContainer.replaceChildren();

        if (questions.length === 0) {
            questionContainer.textContent = "No questions available.";
            return;
        }

        questions.forEach(item => {

            const button = document.createElement("button");

            button.type = "button";
            button.className = "suggestion";
            button.textContent = formatQuestion(item.question);

            button.addEventListener("click", () => {
                sendQuestion(item.question);
            });

            questionContainer.appendChild(button);

        });

    } catch (error) {

        if (requestId !== latestRequest) {
            return;
        }

        questionContainer.textContent = "Unable to load questions.";

        console.error(error);
    }
}

// Category click events
categoryCards.forEach(card => {

    card.addEventListener("click", () => {

        categoryCards.forEach(item => {
            item.classList.remove("active-category");
        });

        card.classList.add("active-category");

        loadCategory(card.dataset.category);

    });

});