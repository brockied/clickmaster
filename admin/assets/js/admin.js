// Admin Panel JavaScript

// Confirm deletion for posts/comments
function confirmDelete(url) {
    if (confirm("Are you sure you want to delete this item?")) {
        window.location.href = url;
    }
}

// Live preview for Add Post page
function updatePreview() {
    const title = document.getElementById('title');
    const description = document.getElementById('description');
    const youtube = document.getElementById('youtube_url');
    const content = document.getElementById('content');

    if (title) {
        const previewTitle = document.getElementById('preview-title');
        if (previewTitle) previewTitle.innerText = title.value;
    }

    if (description) {
        const previewDesc = document.getElementById('preview-desc');
        if (previewDesc) previewDesc.innerText = description.value;
    }

    if (youtube) {
        const previewVideo = document.getElementById('preview-video');
        if (previewVideo) {
            if (youtube.value.trim() !== "") {
                previewVideo.src = youtube.value.replace("watch?v=", "embed/");
                previewVideo.style.display = 'block';
            } else {
                previewVideo.style.display = 'none';
            }
        }
    }

    if (content) {
        const previewContent = document.getElementById('preview-content');
        if (previewContent) previewContent.innerHTML = content.value;
    }
}

// Preview featured image before upload
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const previewImg = document.getElementById('preview-img');
        if(previewImg) previewImg.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

// Auto-bind events if elements exist
document.addEventListener('DOMContentLoaded', () => {
    const title = document.getElementById('title');
    const description = document.getElementById('description');
    const youtube = document.getElementById('youtube_url');
    const content = document.getElementById('content');
    const featuredImage = document.querySelector('input[name="featured_image"]');

    if(title) title.addEventListener('input', updatePreview);
    if(description) description.addEventListener('input', updatePreview);
    if(youtube) youtube.addEventListener('input', updatePreview);
    if(content) content.addEventListener('input', updatePreview);
    if(featuredImage) featuredImage.addEventListener('change', previewImage);
});
