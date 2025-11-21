// Preview de l'image sélectionnée
document.getElementById("img").addEventListener("change", function (e) {
  const file = e.target.files[0];
  if (file) {
    // Vérification de la taille (2MB max)
    if (file.size > 2 * 1024 * 1024) {
      alert("Le fichier est trop volumineux (max 2MB)");
      this.value = "";
      return;
    }

    // Auto-remplissage du nom si vide
    const nameInput = document.getElementById("name");
    if (!nameInput.value) {
      nameInput.value = file.name.split(".")[0];
    }

    // Auto-remplissage de l'alt si vide
    const altInput = document.getElementById("alt");
    if (!altInput.value) {
      altInput.value = file.name.split(".")[0];
    }
  }
});

// Validation côté client
document.querySelector("form").addEventListener("submit", function (e) {
  const name = document.getElementById("name").value.trim();
  const description = document.getElementById("description").value.trim();
  const alt = document.getElementById("alt").value.trim();
  const category = document.getElementById("category").value;
  const img = document.getElementById("img").files[0];

  if (!name || !description || !alt || !category || !img) {
    e.preventDefault();
    alert("Veuillez remplir tous les champs obligatoires");
  }
});
