console.log("photo-gallery.js loaded");

document.addEventListener("DOMContentLoaded", () => {
    const thumbnails = document.querySelectorAll('.photo-thumbnail');
    const lightbox = document.getElementById('photo-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const prevBtn = document.getElementById('lightbox-prev');
    const nextBtn = document.getElementById('lightbox-next');
	const commentBtn = document.getElementById('lightbox-comment');

    let currentIndex = -1;

    const fullImageUrls = Array.from(thumbnails).map(thumb => ({
        url: thumb.dataset.fullUrl,
        caption: thumb.dataset.title,
        alt: thumb.dataset.caption,
		permalink: thumb.getAttribute("data-permalink")
    }));

    fullImageUrls.forEach(image => {
        const img = new Image();
        img.src = image.url;
    });

function showImage(index) {
        if (index < 0 || index >= fullImageUrls.length) return;
        currentIndex = index;
        const image = fullImageUrls[index];
    
        const thumb = thumbnails[index].querySelector('img');
        lightboxImg.src = thumb.src;
    
        const fullImg = new Image();
        fullImg.src = image.url;
        fullImg.onload = () => {
            lightboxImg.src = image.url;
        };
    
        lightboxImg.alt = image.alt;
        lightboxImg.title = image.alt;
        lightboxCaption.textContent = image.caption;
        lightbox.classList.remove('hidden');
		commentBtn.href = image.permalink;
    }

    thumbnails.forEach((thumb, index) => {
        thumb.addEventListener('click', () => {
            showImage(index);
        });
    });

    prevBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        showImage((currentIndex - 1 + fullImageUrls.length) % fullImageUrls.length);
    });

    nextBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        showImage((currentIndex + 1) % fullImageUrls.length);
    });

    lightbox.addEventListener('click', () => {
        lightbox.classList.add('hidden');
        lightboxImg.src = "";
        currentIndex = -1;
    });

    lightboxImg.addEventListener('mouseover', () => {
        lightboxCaption.style.display = 'block';
    });

    lightboxImg.addEventListener('mouseout', () => {
        lightboxCaption.style.display = 'none';
    });
});
