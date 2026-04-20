// ===== IMAGE UPLOAD =====
const uploadArea   = document.getElementById("uploadArea");
const imageInput   = document.getElementById("imageInput");
const imagePreview = document.getElementById("imagePreview");
const previewImg   = document.getElementById("previewImg");
const removeImg    = document.getElementById("removeImg");

uploadArea.addEventListener("click", () => imageInput.click());

uploadArea.addEventListener("dragover", (e) => {
    e.preventDefault();
    uploadArea.classList.add("dragover");
});

uploadArea.addEventListener("dragleave", () => {
    uploadArea.classList.remove("dragover");
});

uploadArea.addEventListener("drop", (e) => {
    e.preventDefault();
    uploadArea.classList.remove("dragover");
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith("image/")) {
        const dt = new DataTransfer();
        dt.items.add(file);
        imageInput.files = dt.files;
        handleImage(file);
    }
});

imageInput.addEventListener("change", () => {
    const file = imageInput.files[0];
    if (file) handleImage(file);
});

function handleImage(file) {
    const reader = new FileReader();
    reader.onload = (e) => {
        previewImg.src = e.target.result;
        uploadArea.style.display   = "none";
        imagePreview.style.display = "block";
    };
    reader.readAsDataURL(file);
}

removeImg.addEventListener("click", () => {
    previewImg.src   = "";
    imageInput.value = "";
    uploadArea.style.display   = "block";
    imagePreview.style.display = "none";
});