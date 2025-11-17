/**
 * JavaScript principal de l'application
 */

function toggleComments(postId) {
  const commentsSection = document.getElementById("comments-" + postId)
  if (commentsSection) {
    commentsSection.style.display = commentsSection.style.display === "none" ? "block" : "none"
  }
}

// Ajouter des event listeners au chargement du DOM
document.addEventListener("DOMContentLoaded", () => {
  // Code d'initialisation
})
