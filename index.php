<?php
require_once __DIR__ . '/db.php';

// Touch DB to ensure seeded on first load.
getDb();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auto Caption Generator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light text-dark">
<nav class="navbar navbar-light shadow-sm mb-4">
    <div class="container">
        <span class="navbar-brand fw-semibold brand-title">
            <span class="brand-dot"></span>
            Automatic Caption Generator
        </span>
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#manualBookModal">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16" style="margin-right: 4px;">
                <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.81 8.985.936 8 1.783z"/>
            </svg>
            Manual Book
        </button>
    </div>
</nav>

<main class="container">
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <div class="card glass shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Vibe & Context</h5>
                    <form id="captionForm" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Vibe Foto</label>
                            <select class="form-select" name="vibe" required>
                                <option value="" selected disabled>Pilih vibe</option>
                                <option value="Chill">Chill</option>
                                <option value="Energetic">Energetic</option>
                                <option value="Aesthetic">Aesthetic</option>
                                <option value="Professional">Professional</option>
                                <option value="Playful">Playful</option>
                                <option value="Moody">Moody</option>
                                <option value="Travel">Travel</option>
                                <option value="Luxury">Luxury</option>
                            </select>
                            <div class="invalid-feedback">Pilih salah satu vibe.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tema/Keyword</label>
                            <input type="text" class="form-control" name="keyword" placeholder="mis. sunset di pantai" required>
                            <div class="invalid-feedback">Isi tema atau keyword.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Platform</label>
                            <select class="form-select" name="platform">
                                <option value="instagram">Instagram</option>
                                <option value="tiktok">TikTok</option>
                                <option value="twitter">Twitter/X</option>
                                <option value="linkedin">LinkedIn</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah opsi caption</label>
                            <select class="form-select" name="optionCount">
                                <option value="3">3 opsi</option>
                                <option value="4">4 opsi</option>
                                <option value="5" selected>5 opsi</option>
                                <option value="6">6 opsi</option>
                            </select>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="ctaSwitch" name="includeCta" checked>
                            <label class="form-check-label" for="ctaSwitch">Tambahkan Call-to-Action</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="mixVibes" name="mixVibes">
                            <label class="form-check-label" for="mixVibes">Mix template lintas vibe (lebih variatif)</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                            <span class="spinner-border spinner-border-sm d-none" id="loadingSpinner"></span>
                            <span>Generate Caption</span>
                        </button>
                    </form>
                    <hr class="my-4">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">Preset Cepat</h6>
                            <small class="text-muted">Klik untuk isi otomatis</small>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-outline-primary btn-sm preset-btn" data-vibe="Chill" data-keyword="sunset di pantai" data-platform="instagram">Sunset Chill</button>
                            <button class="btn btn-outline-primary btn-sm preset-btn" data-vibe="Energetic" data-keyword="morning workout" data-platform="tiktok">Workout Boost</button>
                            <button class="btn btn-outline-primary btn-sm preset-btn" data-vibe="Aesthetic" data-keyword="coffee shop vibes" data-platform="instagram">Cafe Aesthetic</button>
                            <button class="btn btn-outline-primary btn-sm preset-btn" data-vibe="Professional" data-keyword="team meetup" data-platform="linkedin">Tim Profesional</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">Caption Terbaik</h5>
                    <span class="text-secondary small">Rule-based mix: template + quote + slang</span>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" id="copyAllBtn" disabled>Copy semua caption</button>
                    <button class="btn btn-outline-primary btn-sm" id="copyAllWithTagsBtn" disabled>Copy caption + hashtag</button>
                    <button class="btn btn-outline-secondary btn-sm" id="downloadBtn" disabled>Download .txt</button>
                    <button class="btn btn-outline-secondary btn-sm" id="reshuffleBtn" disabled>Reshuffle</button>
                </div>
            </div>
            <div id="resultArea" class="row g-3 mb-3">
                <div class="col-12">
                    <div class="placeholder-card card glass-subtle border border-secondary">
                        <div class="card-body text-secondary">
                            Isi form di kiri untuk melihat 3-6 opsi caption unik yang siap pakai.
                        </div>
                    </div>
                </div>
            </div>
            <div class="card glass-subtle border border-secondary" id="hashtagCard">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Hashtag rekomendasi</h6>
                        <button class="btn btn-outline-primary btn-sm" id="copyTagsBtn" disabled>Copy hashtag</button>
                    </div>
                    <div id="hashtagList" class="d-flex flex-wrap gap-2 small text-secondary">
                        <span class="text-muted">Generate caption untuk melihat hashtag.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="copyToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">Caption copied!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Manual Book Modal -->
<div class="modal fade" id="manualBookModal" tabindex="-1" aria-labelledby="manualBookModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="manualBookModalLabel">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-book me-2" viewBox="0 0 16 16">
                        <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.81 8.985.936 8 1.783z"/>
                    </svg>
                    Manual Book
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="manualBookContent">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>

