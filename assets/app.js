const form = document.querySelector('#captionForm');
const resultArea = document.querySelector('#resultArea');
const spinner = document.querySelector('#loadingSpinner');
const copyToastEl = document.querySelector('#copyToast');
const toast = copyToastEl ? new bootstrap.Toast(copyToastEl) : null;
const presets = document.querySelectorAll('.preset-btn');
const copyAllBtn = document.querySelector('#copyAllBtn');
const copyAllWithTagsBtn = document.querySelector('#copyAllWithTagsBtn');
const copyTagsBtn = document.querySelector('#copyTagsBtn');
const reshuffleBtn = document.querySelector('#reshuffleBtn');
const downloadBtn = document.querySelector('#downloadBtn');
const hashtagList = document.querySelector('#hashtagList');

let lastPayload = null;
let lastResult = { captions: [], hashtags: [] };

const renderCaptions = (captions) => {
    resultArea.innerHTML = '';
    captions.forEach((caption, idx) => {
        const col = document.createElement('div');
        col.className = 'col-12';
        col.innerHTML = `
            <div class="card glass-subtle border border-secondary caption-card">
                <div class="card-body d-flex align-items-start">
                    <div class="flex-grow-1">
                        <div class="text-secondary small mb-1">Option ${idx + 1}</div>
                        <p class="mb-0 caption-text">${caption}</p>
                    </div>
                    <button class="btn btn-outline-light btn-sm ms-3 copy-btn" data-caption="${caption.replace(/"/g, '&quot;')}">
                        Copy
                    </button>
                </div>
            </div>
        `;
        resultArea.appendChild(col);
    });
};

const renderHashtags = (tags = []) => {
    hashtagList.innerHTML = '';
    if (!tags.length) {
        hashtagList.innerHTML = '<span class="text-muted">Generate caption untuk melihat hashtag.</span>';
        return;
    }
    tags.forEach((tag) => {
        const span = document.createElement('span');
        span.className = 'badge bg-light text-dark border border-secondary';
        span.textContent = tag;
        hashtagList.appendChild(span);
    });
};

const setLoading = (state) => {
    spinner?.classList.toggle('d-none', !state);
    form.querySelector('button[type="submit"]').disabled = state;
    copyAllBtn.disabled = state;
    copyAllWithTagsBtn.disabled = state;
    copyTagsBtn.disabled = state;
    reshuffleBtn.disabled = state;
    downloadBtn.disabled = state;
};

const setActionsEnabled = (hasData) => {
    copyAllBtn.disabled = !hasData;
    copyAllWithTagsBtn.disabled = !hasData;
    copyTagsBtn.disabled = !hasData;
    reshuffleBtn.disabled = !hasData;
    downloadBtn.disabled = !hasData;
};

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }

    setLoading(true);
    try {
        const payload = {
            vibe: form.vibe.value,
            keyword: form.keyword.value.trim(),
            platform: form.platform.value,
            includeCta: form.includeCta.checked,
            optionCount: Number(form.optionCount.value) || 5,
            mixVibes: form.mixVibes.checked,
        };

        const res = await fetch('generate.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload),
        });

        const data = await res.json();
        if (!res.ok) {
            throw new Error(data.error || 'Gagal generate caption');
        }

        renderCaptions(data.captions);
        renderHashtags(data.hashtags);
        lastPayload = payload;
        lastResult = { captions: data.captions, hashtags: data.hashtags };
        setActionsEnabled(true);
    } catch (err) {
        resultArea.innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">${err.message}</div>
            </div>
        `;
        renderHashtags([]);
        setActionsEnabled(false);
        lastResult = { captions: [], hashtags: [] };
    } finally {
        setLoading(false);
    }
});

resultArea.addEventListener('click', async (e) => {
    const btn = e.target.closest('.copy-btn');
    if (!btn) return;
    const caption = btn.getAttribute('data-caption');
    try {
        await navigator.clipboard.writeText(caption);
        toast?.show();
    } catch (err) {
        alert('Clipboard tidak tersedia di browser ini.');
    }
});

presets.forEach((btn) => {
    btn.addEventListener('click', () => {
        form.vibe.value = btn.dataset.vibe;
        form.keyword.value = btn.dataset.keyword;
        form.platform.value = btn.dataset.platform;
        form.includeCta.checked = true;
        form.classList.remove('was-validated');
    });
});

copyAllBtn.addEventListener('click', async () => {
    const texts = [...resultArea.querySelectorAll('.caption-text')].map((p) => p.textContent.trim());
    if (!texts.length) return;
    try {
        await navigator.clipboard.writeText(texts.join('\n\n'));
        toast?.show();
    } catch (err) {
        alert('Clipboard tidak tersedia di browser ini.');
    }
});

copyAllWithTagsBtn.addEventListener('click', async () => {
    if (!lastResult.captions.length) return;
    const content = [
        'Captions:',
        ...lastResult.captions.map((c, idx) => `${idx + 1}. ${c}`),
        '',
        'Hashtags:',
        lastResult.hashtags.join(' '),
    ].join('\n');
    try {
        await navigator.clipboard.writeText(content);
        toast?.show();
    } catch (err) {
        alert('Clipboard tidak tersedia di browser ini.');
    }
});

copyTagsBtn.addEventListener('click', async () => {
    const tags = [...hashtagList.querySelectorAll('.badge')].map((el) => el.textContent);
    if (!tags.length) return;
    try {
        await navigator.clipboard.writeText(tags.join(' '));
        toast?.show();
    } catch (err) {
        alert('Clipboard tidak tersedia di browser ini.');
    }
});

reshuffleBtn.addEventListener('click', () => {
    if (!lastPayload) return;
    form.dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}));
});

downloadBtn.addEventListener('click', () => {
    if (!lastResult.captions.length) return;
    const content = [
        'Captions:',
        ...lastResult.captions.map((c, idx) => `${idx + 1}. ${c}`),
        '',
        'Hashtags:',
        lastResult.hashtags.join(' '),
    ].join('\n');
    const blob = new Blob([content], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'captions.txt';
    a.click();
    URL.revokeObjectURL(url);
});

setActionsEnabled(false);

// Manual Book Modal Handler
const manualBookModal = document.querySelector('#manualBookModal');
const manualBookContent = document.querySelector('#manualBookContent');

if (manualBookModal && manualBookContent) {
    manualBookModal.addEventListener('show.bs.modal', async () => {
        manualBookContent.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;
        
        try {
            const response = await fetch('manual.php');
            if (!response.ok) throw new Error('Gagal memuat manual book');
            const data = await response.json();
            
            if (data.error) {
                throw new Error(data.error);
            }
            
            const text = data.content;
            
            // Format text dengan line breaks dan styling
            const formatted = text
                .split('\n')
                .map(line => {
                    line = line.trim();
                    if (!line) return '<br>';
                    // Header detection (no leading numbers or dashes)
                    if (line && !line.match(/^[\d\.\-\s]/) && line.length < 50 && !line.includes(':')) {
                        return `<h6 class="mt-3 mb-2 fw-bold text-primary">${line}</h6>`;
                    }
                    // Numbered list items
                    if (line.match(/^\d+\./)) {
                        return `<div class="mb-1">${line}</div>`;
                    }
                    // Regular text
                    return `<div class="mb-2">${line}</div>`;
                })
                .join('');
            
            manualBookContent.innerHTML = formatted;
        } catch (err) {
            manualBookContent.innerHTML = `
                <div class="alert alert-danger">
                    <strong>Error:</strong> ${err.message}
                </div>
            `;
        }
    });
}

