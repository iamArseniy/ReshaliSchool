document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".check-btn").forEach(function(button) {
        button.addEventListener("click", function() {
            const li = button.closest("li");
            const input = li.querySelector(".answer-input");
            const feedback = li.querySelector(".feedback");
            const correct = li.getAttribute("data-correct").trim().toLowerCase();
            const solution = li.getAttribute("data-solution");

            const userAnswer = input.value.trim().toLowerCase();

            if (userAnswer === correct) {
                feedback.innerHTML = "<span class='correct'>Правильно! ✓</span>";
            } else {
                feedback.innerHTML = "<span class='incorrect'>Неправильно. ✗</span>" +
                    (solution ? "<div class='solution'>Решение: " + solution + "</div>" : "");
            }
        });
    });
});