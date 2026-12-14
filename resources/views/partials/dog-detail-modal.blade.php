<!-- SHARED RICH DOG DETAIL MODAL (Spacious View More: 1-5 Photos Carousel, Video, Fee, About, Health Info) -->
<div id="dog-detail-modal" onclick="if (event.target === this) closeDogDetailModal()" class="hidden fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
    <div id="dog-detail-scroll" tabindex="-1" class="bg-white rounded-3xl max-w-4xl w-full max-h-[92vh] overflow-y-auto shadow-2xl relative outline-none">
        <button type="button"
                onclick="closeDogDetailModal()"
                class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-zinc-700 text-2xl font-bold shadow-md flex items-center justify-center transition"
                aria-label="Close dog details">
            &times;
        </button>

        <!-- Media Stage: Main Photo Carousel (5s Auto-Advance, Uncropped Contain + Blurred Backdrop) OR Video Player -->
        <div class="bg-stone-900 relative group">
            <div id="detail-photo-stage" class="relative h-72 sm:h-96 bg-stone-900 overflow-hidden select-none flex items-center justify-center">
                <img id="detail-dog-image-bg" src="/images/auth-dog-side.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover blur-2xl scale-110 opacity-45 pointer-events-none">
                <img id="detail-dog-image" src="/images/auth-dog-side.jpg" alt="Dog" class="relative z-10 w-full h-full object-contain transition-opacity duration-500">

                <!-- Carousel Arrows (Visible when >1 photo) -->
                <button type="button"
                        id="detail-carousel-prev"
                        onclick="prevDetailPhoto()"
                        class="hidden z-20 absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/55 hover:bg-black/75 text-white font-bold flex items-center justify-center shadow-md transition"
                        aria-label="Previous photo">
                    &#8249;
                </button>
                <button type="button"
                        id="detail-carousel-next"
                        onclick="nextDetailPhoto()"
                        class="hidden z-20 absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/55 hover:bg-black/75 text-white font-bold flex items-center justify-center shadow-md transition"
                        aria-label="Next photo">
                    &#8250;
                </button>

                <!-- Slide Counter & Dots -->
                <div id="detail-carousel-dots" class="hidden z-20 absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/45 backdrop-blur-xs"></div>
                <span id="detail-carousel-counter" class="hidden z-20 absolute bottom-3 right-3 px-2.5 py-0.5 rounded-full bg-black/60 text-white text-[10px] font-bold">
                    1 / 1
                </span>
            </div>

            <div id="detail-video-stage" class="hidden relative h-72 sm:h-96 bg-black flex items-center justify-center overflow-hidden">
                <div id="detail-video-loading" class="hidden absolute inset-0 z-10 flex flex-col items-center justify-center gap-2 bg-black/80 text-white text-xs font-bold pointer-events-none">
                    <span class="w-7 h-7 rounded-full border-2 border-white/30 border-t-white animate-spin"></span>
                    <span>Loading video...</span>
                </div>
                <video id="detail-dog-video" controls playsinline preload="metadata" class="w-full h-full object-contain hidden"></video>
                <iframe id="detail-dog-iframe" class="w-full h-full hidden" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"></iframe>
                <div id="detail-video-external-card" class="hidden relative w-full h-full flex flex-col items-center justify-center text-center p-6 overflow-hidden">
                    <img id="detail-video-external-bg" src="/images/auth-dog-side.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-35 pointer-events-none">
                    <div class="relative z-10 max-w-sm space-y-3">
                        <div class="w-14 h-14 mx-auto rounded-full bg-[#b4533c] text-white flex items-center justify-center shadow-lg text-xl font-black">
                            ▶
                        </div>
                        <p class="text-white text-sm font-black">External Video Link</p>
                        <p class="text-stone-300 text-xs leading-relaxed">This video is hosted on an external website that blocks inline playback. Click below to watch it immediately.</p>
                        <a id="detail-video-external-btn" href="#" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#b4533c] hover:bg-[#923f2b] text-white text-xs font-black shadow-md transition">
                            Open Video ↗
                        </a>
                    </div>
                </div>
                <a id="detail-video-external" href="#" target="_blank" rel="noopener noreferrer"
                   class="hidden absolute bottom-3 left-3 z-20 px-3 py-1.5 rounded-full bg-black/75 hover:bg-black text-white text-[11px] font-bold border border-white/20 backdrop-blur-xs transition">
                    Open on YouTube ↗
                </a>
            </div>
        </div>

        <!-- 1-5 Photos Thumbnail Strip + Watch Video Toggle -->
        <div id="detail-media-controls" class="px-6 py-3 bg-stone-50 border-b border-stone-200 flex flex-wrap items-center justify-between gap-3">
            <div id="detail-thumbnails" class="flex items-center gap-2 overflow-x-auto py-0.5"></div>

            <div id="detail-video-toggle-wrap" class="hidden flex items-center gap-2">
                <button type="button" id="btn-show-photos" onclick="switchDetailMedia('photos')" class="px-3 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition">
                    Photos
                </button>
                <button type="button" id="btn-show-video" onclick="switchDetailMedia('video')" class="px-3 py-1.5 rounded-full text-xs font-bold bg-white border border-stone-300 text-zinc-900 hover:bg-stone-100 transition">
                    ▶ Watch Video
                </button>
            </div>
        </div>

        <div class="p-6 sm:p-10 space-y-7">
            <!-- Header: Name, Breed, City -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-stone-100">
                <div>
                    <h3 id="detail-dog-name" class="text-2xl sm:text-3xl font-black text-zinc-900">Dog Name</h3>
                    <button type="button"
                            id="detail-dog-breed-city"
                            onclick="scrollToDetailLocationMap()"
                            title="View location on map"
                            class="text-sm sm:text-base font-bold text-[#b4533c] hover:underline mt-1 text-left cursor-pointer">Breed • City</button>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span id="detail-dog-gender-badge" class="px-3.5 py-1.5 rounded-full bg-stone-100 text-zinc-700 text-xs font-bold">Male</span>
                    <span id="detail-dog-age-badge" class="px-3.5 py-1.5 rounded-full bg-[#f3ddd1]/55 text-zinc-900 text-xs font-bold">Age</span>
                    <span id="detail-dog-size-badge" class="px-3.5 py-1.5 rounded-full bg-stone-100 text-zinc-700 text-xs font-bold">Medium</span>
                </div>
            </div>

            <!-- Adoption Fee Row -->
            <div class="flex items-center justify-between py-4 px-5 rounded-2xl bg-[#fbf7f0] border border-stone-200">
                <span class="text-sm sm:text-base font-semibold text-zinc-600">Adoption fee</span>
                <span id="detail-dog-fee" class="text-xl font-black text-zinc-900">$250</span>
            </div>

            <!-- Basic Attributes Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                    <span class="text-[11px] font-bold uppercase text-zinc-400 block">Color</span>
                    <span id="detail-dog-color" class="font-bold text-zinc-800 mt-1 block">—</span>
                </div>
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                    <span class="text-[11px] font-bold uppercase text-zinc-400 block">Weight</span>
                    <span id="detail-dog-weight" class="font-bold text-zinc-800 mt-1 block">—</span>
                </div>
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                    <span class="text-[11px] font-bold uppercase text-zinc-400 block">Date of Birth</span>
                    <span id="detail-dog-dob" class="font-bold text-zinc-800 mt-1 block">—</span>
                </div>
                <button type="button"
                        onclick="scrollToDetailLocationMap()"
                        class="p-4 rounded-2xl bg-stone-50 hover:bg-[#f3ddd1]/40 border border-stone-100 hover:border-[#b4533c]/30 text-left transition cursor-pointer">
                    <span class="text-[11px] font-bold uppercase text-zinc-400 block">Address</span>
                    <span id="detail-dog-address" class="font-bold text-zinc-800 mt-1 block truncate">—</span>
                </button>
            </div>

            <!-- Interactive Location Map -->
            <div id="detail-location-map-section" class="hidden space-y-3 pt-1">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h4 class="text-lg font-black text-zinc-900 flex items-center gap-2">
                        <span>📍</span>
                        <span>Location on Map</span>
                    </h4>
                    <a id="detail-google-maps-link"
                       href="#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#fbf7f0] hover:bg-[#f3ddd1]/60 text-[#b4533c] border border-[#b4533c]/25 transition">
                        Open in Google Maps ↗
                    </a>
                </div>
                <div class="rounded-2xl overflow-hidden border border-stone-200 bg-stone-100 h-56 sm:h-64 relative">
                    <iframe id="detail-location-map-iframe"
                            title="Dog location map"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <!-- About [Name] -->
            <div class="space-y-2">
                <h4 id="detail-about-heading" class="text-lg font-black text-zinc-900">About</h4>
                <p id="detail-dog-description" class="text-sm sm:text-base text-zinc-700 leading-relaxed"></p>
            </div>

            <!-- Health Information -->
            <div class="pt-5 border-t border-stone-100 space-y-4">
                <h4 class="text-lg font-black text-zinc-900">Health information</h4>

                <div class="divide-y divide-stone-100 text-sm sm:text-base">
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-zinc-600">Vaccination</span>
                        <span id="detail-health-vaccinated" class="px-3.5 py-1 rounded-full text-xs font-bold bg-[#f3ddd1]/70 text-[#b4533c]">Vaccinated</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-zinc-600">Deworming</span>
                        <span id="detail-health-dewormed" class="px-3.5 py-1 rounded-full text-xs font-bold bg-[#f3ddd1]/70 text-[#b4533c]">Completed</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-zinc-600">Neutered / Spayed</span>
                        <span id="detail-health-neutered" class="px-3.5 py-1 rounded-full text-xs font-bold bg-stone-100 text-zinc-700">Not yet</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-zinc-600">Microchipped</span>
                        <span id="detail-health-microchipped" class="px-3.5 py-1 rounded-full text-xs font-bold bg-[#f3ddd1]/70 text-[#b4533c]">Microchipped</span>
                    </div>
                </div>

                <div id="detail-medical-notes-wrap" class="hidden p-4 rounded-2xl bg-[#fbf7f0] border border-stone-200 text-sm text-zinc-900">
                    <span class="font-bold block mb-1">Medical conditions or special care:</span>
                    <span id="detail-medical-notes"></span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-stone-100">
                <div class="text-xs text-zinc-500">
                    Listed by <span id="detail-dog-provider" class="font-bold text-zinc-800"></span>
                </div>

                @if (($modalMode ?? 'client') === 'provider')
                    <div class="flex items-center gap-2.5">
                        <button type="button"
                                id="detail-modify-btn"
                                class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                            Modify
                        </button>

                        <form id="detail-delete-form" method="POST" action="">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 transition">
                                Delete
                            </button>
                        </form>
                    </div>
                @elseif (($modalMode ?? 'client') === 'admin')
                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-stone-100 text-zinc-600 border border-stone-200">
                        Read-Only View
                    </span>
                @else
                    <button type="button"
                            id="detail-adopt-btn"
                            class="px-6 py-2.5 rounded-xl text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition">
                        Adopt Me
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    let detailCarouselPhotos = [];
    let detailCarouselIndex = 0;
    let detailCarouselTimer = null;
    let pendingDetailVideo = null;
    let loadedDetailVideoSrc = null;

    function stopDetailCarousel() {
        if (detailCarouselTimer) {
            clearInterval(detailCarouselTimer);
            detailCarouselTimer = null;
        }
    }

    function startDetailCarousel() {
        stopDetailCarousel();
        if (detailCarouselPhotos.length > 1) {
            detailCarouselTimer = setInterval(function() {
                goToDetailPhoto(detailCarouselIndex + 1, false);
            }, 5000);
        }
    }

    function goToDetailPhoto(index, resetTimer = true) {
        if (!detailCarouselPhotos.length) {
            return;
        }
        detailCarouselIndex = ((index % detailCarouselPhotos.length) + detailCarouselPhotos.length) % detailCarouselPhotos.length;

        const mainImg = document.getElementById('detail-dog-image');
        const bgImg = document.getElementById('detail-dog-image-bg');
        if (bgImg) {
            bgImg.src = detailCarouselPhotos[detailCarouselIndex];
        }
        if (mainImg) {
            mainImg.style.opacity = '0.35';
            mainImg.src = detailCarouselPhotos[detailCarouselIndex];
            setTimeout(() => {
                mainImg.style.opacity = '1';
            }, 90);
        }

        const thumbsEl = document.getElementById('detail-thumbnails');
        if (thumbsEl) {
            thumbsEl.querySelectorAll('button').forEach((b, idx) => {
                b.className = idx === detailCarouselIndex
                    ? 'w-12 h-12 rounded-xl overflow-hidden border-2 border-[#b4533c] ring-2 ring-[#b4533c]/25 shrink-0 transition'
                    : 'w-12 h-12 rounded-xl overflow-hidden border-2 border-stone-200 hover:border-[#b4533c] opacity-75 hover:opacity-100 shrink-0 transition';
            });
        }

        const dotsEl = document.getElementById('detail-carousel-dots');
        if (dotsEl) {
            dotsEl.querySelectorAll('button').forEach((d, idx) => {
                d.className = idx === detailCarouselIndex
                    ? 'w-4 h-1.5 rounded-full bg-white transition-all'
                    : 'w-1.5 h-1.5 rounded-full bg-white/50 hover:bg-white/80 transition-all';
            });
        }

        const counterEl = document.getElementById('detail-carousel-counter');
        if (counterEl && detailCarouselPhotos.length > 1) {
            counterEl.textContent = `${detailCarouselIndex + 1} / ${detailCarouselPhotos.length}`;
        }

        if (resetTimer) {
            startDetailCarousel();
        }
    }

    function prevDetailPhoto() {
        switchDetailMedia('photos');
        goToDetailPhoto(detailCarouselIndex - 1, true);
    }

    function nextDetailPhoto() {
        switchDetailMedia('photos');
        goToDetailPhoto(detailCarouselIndex + 1, true);
    }

    let detailVideoFallbackTimer = null;

    function showDetailExternalVideoCard(url) {
        const videoEl = document.getElementById('detail-dog-video');
        const iframeEl = document.getElementById('detail-dog-iframe');
        const loadingEl = document.getElementById('detail-video-loading');
        const externalEl = document.getElementById('detail-video-external');
        const cardEl = document.getElementById('detail-video-external-card');
        const btnEl = document.getElementById('detail-video-external-btn');
        const bgEl = document.getElementById('detail-video-external-bg');

        if (detailVideoFallbackTimer) {
            clearTimeout(detailVideoFallbackTimer);
            detailVideoFallbackTimer = null;
        }
        if (loadingEl) loadingEl.classList.add('hidden');
        if (videoEl) {
            videoEl.pause();
            videoEl.classList.add('hidden');
        }
        if (iframeEl) iframeEl.classList.add('hidden');
        if (externalEl) externalEl.classList.add('hidden');
        if (bgEl && detailCarouselPhotos.length > 0) {
            bgEl.src = detailCarouselPhotos[0];
        }
        if (btnEl) {
            btnEl.href = url;
        }
        if (cardEl) {
            cardEl.classList.remove('hidden');
            window.retranslateElement?.(cardEl);
        }
    }

    function unloadDetailVideo() {
        const videoEl = document.getElementById('detail-dog-video');
        const iframeEl = document.getElementById('detail-dog-iframe');
        const loadingEl = document.getElementById('detail-video-loading');
        const cardEl = document.getElementById('detail-video-external-card');
        if (detailVideoFallbackTimer) {
            clearTimeout(detailVideoFallbackTimer);
            detailVideoFallbackTimer = null;
        }
        if (loadingEl) {
            loadingEl.classList.add('hidden');
        }
        if (cardEl) {
            cardEl.classList.add('hidden');
        }
        if (videoEl) {
            videoEl.onloadeddata = null;
            videoEl.oncanplay = null;
            videoEl.onerror = null;
            videoEl.pause();
            videoEl.removeAttribute('src');
            videoEl.load();
            videoEl.classList.add('hidden');
        }
        if (iframeEl) {
            iframeEl.onload = null;
            iframeEl.removeAttribute('src');
            iframeEl.classList.add('hidden');
        }
        loadedDetailVideoSrc = null;
    }

    function loadPendingDetailVideo() {
        if (!pendingDetailVideo || loadedDetailVideoSrc === pendingDetailVideo.embedSrc) {
            return;
        }
        const videoEl = document.getElementById('detail-dog-video');
        const iframeEl = document.getElementById('detail-dog-iframe');
        const loadingEl = document.getElementById('detail-video-loading');
        const externalEl = document.getElementById('detail-video-external');
        const cardEl = document.getElementById('detail-video-external-card');

        loadedDetailVideoSrc = pendingDetailVideo.embedSrc;
        if (cardEl) cardEl.classList.add('hidden');

        if (pendingDetailVideo.type === 'external') {
            showDetailExternalVideoCard(pendingDetailVideo.originalUrl);
            return;
        }

        if (pendingDetailVideo.type === 'youtube' || pendingDetailVideo.type === 'vimeo') {
            videoEl.classList.add('hidden');
            if (loadingEl) loadingEl.classList.remove('hidden');
            iframeEl.onload = function () {
                if (loadingEl) loadingEl.classList.add('hidden');
            };
            iframeEl.src = pendingDetailVideo.embedSrc;
            iframeEl.classList.remove('hidden');
            if (externalEl && pendingDetailVideo.type === 'youtube') {
                externalEl.href = pendingDetailVideo.originalUrl;
                externalEl.classList.remove('hidden');
            } else if (externalEl) {
                externalEl.classList.add('hidden');
            }
        } else {
            iframeEl.classList.add('hidden');
            if (externalEl) externalEl.classList.add('hidden');
            if (loadingEl) loadingEl.classList.remove('hidden');
            const hideLoading = function () {
                if (detailVideoFallbackTimer) {
                    clearTimeout(detailVideoFallbackTimer);
                    detailVideoFallbackTimer = null;
                }
                if (loadingEl) loadingEl.classList.add('hidden');
            };
            videoEl.onloadeddata = hideLoading;
            videoEl.oncanplay = hideLoading;
            videoEl.onerror = function () {
                showDetailExternalVideoCard(pendingDetailVideo.originalUrl);
            };
            detailVideoFallbackTimer = setTimeout(function () {
                if (videoEl.readyState < 2) {
                    showDetailExternalVideoCard(pendingDetailVideo.originalUrl);
                }
            }, 6000);
            videoEl.src = pendingDetailVideo.embedSrc;
            videoEl.classList.remove('hidden');
            videoEl.load();
            videoEl.play().catch(() => {});
        }
    }

    function scrollToDetailLocationMap() {
        const mapSec = document.getElementById('detail-location-map-section');
        if (mapSec && !mapSec.classList.contains('hidden')) {
            mapSec.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function closeDogDetailModal() {
        stopDetailCarousel();
        unloadDetailVideo();
        pendingDetailVideo = null;
        const mapIframe = document.getElementById('detail-location-map-iframe');
        if (mapIframe) {
            mapIframe.removeAttribute('src');
        }
        const modal = document.getElementById('dog-detail-modal');
        const scrollEl = document.getElementById('dog-detail-scroll');
        if (modal) {
            modal.classList.add('hidden');
        }
        if (scrollEl) {
            scrollEl.scrollTop = 0;
        }
    }

    function switchDetailMedia(mode) {
        const photoStage = document.getElementById('detail-photo-stage');
        const videoStage = document.getElementById('detail-video-stage');
        const btnPhotos = document.getElementById('btn-show-photos');
        const btnVideo = document.getElementById('btn-show-video');

        if (mode === 'video') {
            stopDetailCarousel();
            photoStage.classList.add('hidden');
            videoStage.classList.remove('hidden');
            loadPendingDetailVideo();
            btnVideo.className = 'px-3 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition';
            btnPhotos.className = 'px-3 py-1.5 rounded-full text-xs font-bold bg-white border border-stone-300 text-zinc-900 hover:bg-stone-100 transition';
        } else {
            unloadDetailVideo();
            videoStage.classList.add('hidden');
            photoStage.classList.remove('hidden');
            btnPhotos.className = 'px-3 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition';
            btnVideo.className = 'px-3 py-1.5 rounded-full text-xs font-bold bg-white border border-stone-300 text-zinc-900 hover:bg-stone-100 transition';
            startDetailCarousel();
        }
    }

    function setHealthBadge(elId, isPositive, yesText, noText) {
        const el = document.getElementById(elId);
        if (!el) return;
        el.textContent = isPositive ? yesText : noText;
        el.className = isPositive
            ? 'px-3 py-0.5 rounded-full text-xs font-bold bg-[#f3ddd1]/70 text-[#b4533c]'
            : 'px-3 py-0.5 rounded-full text-xs font-bold bg-stone-100 text-zinc-700';
    }

    function populateDogDetailModal(dog) {
        const photos = Array.isArray(dog.photos) && dog.photos.length > 0
            ? dog.photos.slice(0, 5)
            : [dog.image || '/images/auth-dog-side.jpg'];

        detailCarouselPhotos = photos;
        detailCarouselIndex = 0;

        document.getElementById('detail-dog-image').src = photos[0];
        const bgImg = document.getElementById('detail-dog-image-bg');
        if (bgImg) {
            bgImg.src = photos[0];
        }
        const locationParts = [dog.city, dog.country].filter(Boolean);
        const locationLabel = locationParts.length > 0 ? locationParts.join(', ') : 'Sanctuary';
        document.getElementById('detail-dog-name').textContent = dog.name;
        document.getElementById('detail-about-heading').textContent = `About ${dog.name}`;
        document.getElementById('detail-dog-breed-city').textContent = `${dog.breed} • 📍 ${locationLabel}`;
        document.getElementById('detail-dog-gender-badge').textContent = dog.gender || 'Male';
        document.getElementById('detail-dog-age-badge').textContent = dog.age || 'Young';
        document.getElementById('detail-dog-size-badge').textContent = dog.size || 'Medium';

        const fee = Number(dog.adoption_fee ?? 250);
        document.getElementById('detail-dog-fee').textContent = fee > 0 ? `$${fee.toLocaleString()}` : 'Free Adoption';

        document.getElementById('detail-dog-color').textContent = dog.color || '—';
        document.getElementById('detail-dog-weight').textContent = dog.weight ? `${dog.weight} kg` : '—';
        document.getElementById('detail-dog-dob').textContent = dog.date_of_birth ? String(dog.date_of_birth).slice(0, 10) : '—';
        const rawAddressParts = [dog.address, dog.city, dog.country].map(p => String(p || '').trim()).filter(Boolean);
        const dedupedAddress = [];
        rawAddressParts.forEach(part => {
            if (!dedupedAddress.some(existing => existing.toLowerCase() === part.toLowerCase())) {
                dedupedAddress.push(part);
            }
        });
        const fullAddressLabel = dedupedAddress.join(', ') || '—';
        document.getElementById('detail-dog-address').textContent = fullAddressLabel;

        // Populate embedded OpenStreetMap + Google Maps link for this dog's location
        const mapSection = document.getElementById('detail-location-map-section');
        const mapIframe = document.getElementById('detail-location-map-iframe');
        const gmapsLink = document.getElementById('detail-google-maps-link');
        const lat = dog.latitude !== null && dog.latitude !== undefined && dog.latitude !== '' ? Number(dog.latitude) : NaN;
        const lng = dog.longitude !== null && dog.longitude !== undefined && dog.longitude !== '' ? Number(dog.longitude) : NaN;
        if (mapSection && mapIframe && !Number.isNaN(lat) && !Number.isNaN(lng) && (lat !== 0 || lng !== 0)) {
            const deltaLng = 0.06;
            const deltaLat = 0.04;
            const bbox = `${(lng - deltaLng).toFixed(5)},${(lat - deltaLat).toFixed(5)},${(lng + deltaLng).toFixed(5)},${(lat + deltaLat).toFixed(5)}`;
            mapIframe.src = `https://www.openstreetmap.org/export/embed.html?bbox=${encodeURIComponent(bbox)}&layer=mapnik&marker=${lat.toFixed(6)},${lng.toFixed(6)}`;
            if (gmapsLink) {
                gmapsLink.href = `https://www.google.com/maps/search/?api=1&query=${lat.toFixed(6)},${lng.toFixed(6)}`;
            }
            mapSection.classList.remove('hidden');
        } else if (mapSection && gmapsLink && fullAddressLabel !== '—') {
            mapIframe?.removeAttribute('src');
            gmapsLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(fullAddressLabel)}`;
            mapSection.classList.add('hidden');
        } else if (mapSection) {
            mapIframe?.removeAttribute('src');
            mapSection.classList.add('hidden');
        }
        document.getElementById('detail-dog-description').textContent = dog.description || 'No description provided.';
        document.getElementById('detail-dog-provider').textContent = dog.provider_name || 'Sanctuary Foster';

        setHealthBadge('detail-health-vaccinated', !!dog.vaccinated, 'Vaccinated', 'Not yet');
        setHealthBadge('detail-health-dewormed', dog.dewormed !== false, 'Completed', 'Not yet');
        setHealthBadge('detail-health-neutered', !!dog.neutered, 'Neutered', 'Not yet');
        setHealthBadge('detail-health-microchipped', !!dog.microchipped, 'Microchipped', 'Not yet');

        const medWrap = document.getElementById('detail-medical-notes-wrap');
        const medText = document.getElementById('detail-medical-notes');
        if (dog.medical_conditions) {
            medText.textContent = dog.medical_conditions;
            medWrap.classList.remove('hidden');
        } else {
            medWrap.classList.add('hidden');
        }

        // Thumbnails & Carousel controls (1 to 5 images, auto-rotates every 5s)
        const thumbsEl = document.getElementById('detail-thumbnails');
        const dotsEl = document.getElementById('detail-carousel-dots');
        const prevBtn = document.getElementById('detail-carousel-prev');
        const nextBtn = document.getElementById('detail-carousel-next');
        const counterEl = document.getElementById('detail-carousel-counter');

        thumbsEl.innerHTML = '';
        dotsEl.innerHTML = '';

        const hasMultiple = photos.length > 1;
        prevBtn.classList.toggle('hidden', !hasMultiple);
        nextBtn.classList.toggle('hidden', !hasMultiple);
        dotsEl.classList.toggle('hidden', !hasMultiple);
        counterEl.classList.toggle('hidden', !hasMultiple);
        if (hasMultiple) {
            counterEl.textContent = `1 / ${photos.length}`;
        }

        photos.forEach((src, index) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `w-12 h-12 rounded-xl overflow-hidden border-2 shrink-0 transition ${index === 0 ? 'border-[#b4533c] ring-2 ring-[#b4533c]/25' : 'border-stone-200 hover:border-[#b4533c] opacity-75 hover:opacity-100'}`;
            btn.innerHTML = `<img src="${src}" alt="Photo ${index + 1}" class="w-full h-full object-cover">`;
            btn.onclick = function() {
                switchDetailMedia('photos');
                goToDetailPhoto(index, true);
            };
            thumbsEl.appendChild(btn);

            if (hasMultiple) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.ariaLabel = `Go to photo ${index + 1}`;
                dot.className = index === 0
                    ? 'w-4 h-1.5 rounded-full bg-white transition-all'
                    : 'w-1.5 h-1.5 rounded-full bg-white/50 hover:bg-white/80 transition-all';
                dot.onclick = function() {
                    goToDetailPhoto(index, true);
                };
                dotsEl.appendChild(dot);
            }
        });

        // Video toggle setup (lazy-loaded only when user clicks "Watch Video" so modal opens instantly and YouTube Shorts don't stall in a hidden iframe)
        const videoWrap = document.getElementById('detail-video-toggle-wrap');
        const externalEl = document.getElementById('detail-video-external');

        unloadDetailVideo();
        pendingDetailVideo = null;
        if (externalEl) {
            externalEl.classList.add('hidden');
        }

        if (dog.video_url) {
            videoWrap.classList.remove('hidden');
            const url = String(dog.video_url).trim();
            const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|shorts\/|embed\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
            const vimeoMatch = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);

            const isDirectVideoFile = url.startsWith('/uploads/')
                || url.startsWith('data:video/')
                || /\.(mp4|webm|mov|ogg|m4v)(\?.*)?$/i.test(url);

            if (ytMatch) {
                pendingDetailVideo = {
                    type: 'youtube',
                    embedSrc: `https://www.youtube-nocookie.com/embed/${ytMatch[1]}?autoplay=1&rel=0&playsinline=1&modestbranding=1`,
                    originalUrl: url
                };
            } else if (vimeoMatch) {
                pendingDetailVideo = {
                    type: 'vimeo',
                    embedSrc: `https://player.vimeo.com/video/${vimeoMatch[1]}?autoplay=1`,
                    originalUrl: url
                };
            } else if (isDirectVideoFile) {
                pendingDetailVideo = {
                    type: 'native',
                    embedSrc: url,
                    originalUrl: url
                };
            } else {
                pendingDetailVideo = {
                    type: 'external',
                    embedSrc: url,
                    originalUrl: url
                };
            }
        } else {
            videoWrap.classList.add('hidden');
        }

        switchDetailMedia('photos');
        const modal = document.getElementById('dog-detail-modal');
        const scrollEl = document.getElementById('dog-detail-scroll');
        if (scrollEl) {
            scrollEl.scrollTop = 0;
        }
        window.retranslateElement?.(modal);
        if (modal) {
            modal.classList.remove('hidden');
        }
        if (scrollEl) {
            scrollEl.scrollTop = 0;
            scrollEl.focus({ preventScroll: true });
            requestAnimationFrame(() => {
                scrollEl.scrollTop = 0;
            });
        }
    }
</script>
