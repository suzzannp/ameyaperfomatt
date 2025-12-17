// Enable tap/click to flip cards for mobile
  const flipCards = document.querySelectorAll(".flip-card");
  flipCards.forEach(card => {
    card.addEventListener("click", (e) => {
      // ignore clicks on links/buttons inside the card back if any
      if ((e.target.closest("a") || e.target.closest("button"))) return;
      card.classList.toggle("flipped");
    });
    card.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        card.classList.toggle("flipped");
      }
    });
  });