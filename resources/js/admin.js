// ---- Admin Layout ----
document.addEventListener('DOMContentLoaded', function () {
    initAdminLayout()
    initSettingsSubmenu()
    initTrackForm()
    initArtistForm()
    initAlbumForm()
    initGenreForm()
})

// ---- Settings Submenu Toggle ----
window.toggleSettings = function(btn) {
    var group = btn.closest('[data-settings-group]')
    var submenu = group.querySelector('[data-settings-submenu]')
    var chevron = group.querySelector('[data-settings-chevron]')
    submenu.classList.toggle('hidden')
    if (chevron) chevron.classList.toggle('rotate-180')
}

function initAdminLayout() {
    var sidebar = document.querySelector('.admin-sidebar')
    var main = document.querySelector('.admin-main')
    var overlay = document.querySelector('.admin-mobile-overlay')
    var toggleBtn = document.querySelector('.admin-toggle-sidebar')
    if (!sidebar) return

    // Desktop default: open; mobile default: collapsed
    var isMobile = window.innerWidth < 768
    var sidebarOpen = !isMobile

    function applyState() {
        var mobile = window.innerWidth < 768
        sidebar.classList.toggle('collapsed', !sidebarOpen)
        sidebar.classList.toggle('mobile-open', mobile && sidebarOpen)
        if (main) main.classList.toggle('sidebar-collapsed', !sidebarOpen)
        if (overlay) {
            overlay.style.display = (mobile && sidebarOpen) ? '' : 'none'
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            sidebarOpen = !sidebarOpen
            applyState()
        })
    }

    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebarOpen = false
            applyState()
        })
    }

    window.addEventListener('resize', applyState)
    applyState()

    // Close mobile sidebar on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebarOpen && window.innerWidth < 768) {
            sidebarOpen = false
            applyState()
        }
    })
}

// ---- Track Form ----
function initTrackForm() {
    var form = document.querySelector('[data-component="track-form"]')
    if (!form) return

    var state = {
        audioMode: form.dataset.audioMode || 'upload',
        coverMode: form.dataset.coverMode || 'upload',
        audioName: '',
        coverPreview: null,
        existingCover: form.dataset.existingCover || null
    }

    function render() {
        // Audio mode buttons
        var audioBtns = form.querySelectorAll('[data-audio-toggle]')
        audioBtns.forEach(function (btn) {
            var mode = btn.getAttribute('data-audio-toggle')
            btn.className = 'px-3 py-1 rounded-lg text-xs font-medium transition-all' +
                (state.audioMode === mode ? ' bg-zinc-700 text-white' : ' text-zinc-500 hover:text-white')
        })

        // Audio sections
        var audioUpload = form.querySelector('[data-audio-section="upload"]')
        var audioUrl = form.querySelector('[data-audio-section="url"]')
        if (audioUpload) audioUpload.classList.toggle('hidden', state.audioMode !== 'upload')
        if (audioUrl) audioUrl.classList.toggle('hidden', state.audioMode !== 'url')

        // Audio name
        var audioNameEl = form.querySelector('[data-audio-name]')
        if (audioNameEl) {
            audioNameEl.textContent = state.audioName
            audioNameEl.classList.toggle('hidden', !state.audioName)
        }

        // Cover mode buttons
        var coverBtns = form.querySelectorAll('[data-cover-toggle]')
        coverBtns.forEach(function (btn) {
            var mode = btn.getAttribute('data-cover-toggle')
            btn.className = 'px-3 py-1 rounded-lg text-xs font-medium transition-all' +
                (state.coverMode === mode ? ' bg-zinc-700 text-white' : ' text-zinc-500 hover:text-white')
        })

        // Cover sections
        var coverUpload = form.querySelector('[data-cover-section="upload"]')
        var coverUrl = form.querySelector('[data-cover-section="url"]')
        if (coverUpload) coverUpload.classList.toggle('hidden', state.coverMode !== 'upload')
        if (coverUrl) coverUrl.classList.toggle('hidden', state.coverMode !== 'url')

        // Cover preview
        var coverPreviewImg = form.querySelector('[data-cover-preview]')
        var coverFallback = form.querySelector('[data-cover-fallback]')
        var coverExistingImg = form.querySelector('[data-cover-existing]')
        var hasPreview = !!state.coverPreview
        var hasExisting = !!state.existingCover && !hasPreview

        if (coverPreviewImg) {
            if (hasPreview) {
                coverPreviewImg.src = state.coverPreview
                coverPreviewImg.classList.remove('hidden')
            } else {
                coverPreviewImg.classList.add('hidden')
            }
        }
        if (coverExistingImg) {
            if (hasExisting) {
                coverExistingImg.src = state.existingCover
                coverExistingImg.classList.remove('hidden')
            } else {
                coverExistingImg.classList.add('hidden')
            }
        }
        if (coverFallback) {
            coverFallback.classList.toggle('hidden', hasPreview || hasExisting)
        }
    }

    // Audio mode toggle
    form.querySelectorAll('[data-audio-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            state.audioMode = btn.getAttribute('data-audio-toggle')
            render()
        })
    })

    // Audio file input
    var audioFileInput = form.querySelector('[data-audio-file]')
    if (audioFileInput) {
        audioFileInput.addEventListener('change', function () {
            state.audioName = audioFileInput.files[0]?.name || ''
            render()
        })
    }

    // Cover mode toggle
    form.querySelectorAll('[data-cover-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            state.coverMode = btn.getAttribute('data-cover-toggle')
            render()
        })
    })

    // Cover file
    var coverFileInput = form.querySelector('[data-cover-file]')
    if (coverFileInput) {
        coverFileInput.addEventListener('change', function () {
            var file = coverFileInput.files[0]
            if (file) {
                state.coverPreview = URL.createObjectURL(file)
            } else {
                state.coverPreview = null
            }
            render()
        })
    }

    render()
}

// ---- Settings Submenu Init ----
function initSettingsSubmenu() {
    var chevrons = document.querySelectorAll('[data-settings-chevron]')
    chevrons.forEach(function (c) {
        var submenu = c.closest('[data-settings-group]').querySelector('[data-settings-submenu]')
        if (submenu && !submenu.classList.contains('hidden')) {
            c.classList.add('rotate-180')
        }
    })
}

// ---- Artist Form ----
function initArtistForm() {
    var form = document.querySelector('[data-component="artist-form"]')
    if (!form) return

    var state = {
        imageMode: form.dataset.imageMode || 'upload',
        imagePreview: null,
        existingImage: form.dataset.existingImage || null
    }

    function render() {
        // Image mode buttons
        var imgBtns = form.querySelectorAll('[data-image-toggle]')
        imgBtns.forEach(function (btn) {
            var mode = btn.getAttribute('data-image-toggle')
            btn.className = 'px-3 py-1 rounded-lg text-xs font-medium transition-all' +
                (state.imageMode === mode ? ' bg-zinc-700 text-white' : ' text-zinc-500 hover:text-white')
        })

        // Sections
        var imgUpload = form.querySelector('[data-image-section="upload"]')
        var imgUrl = form.querySelector('[data-image-section="url"]')
        if (imgUpload) imgUpload.classList.toggle('hidden', state.imageMode !== 'upload')
        if (imgUrl) imgUrl.classList.toggle('hidden', state.imageMode !== 'url')

        // Preview
        var previewImg = form.querySelector('[data-image-preview]')
        var existingImg = form.querySelector('[data-image-existing]')
        var fallback = form.querySelector('[data-image-fallback]')
        var hasPreview = !!state.imagePreview
        var hasExisting = !!state.existingImage && !hasPreview

        if (previewImg) {
            if (hasPreview) {
                previewImg.src = state.imagePreview
                previewImg.classList.remove('hidden')
            } else {
                previewImg.classList.add('hidden')
            }
        }
        if (existingImg) {
            if (hasExisting) {
                existingImg.src = state.existingImage
                existingImg.classList.remove('hidden')
            } else {
                existingImg.classList.add('hidden')
            }
        }
        if (fallback) fallback.classList.toggle('hidden', hasPreview || hasExisting)
    }

    form.querySelectorAll('[data-image-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            state.imageMode = btn.getAttribute('data-image-toggle')
            render()
        })
    })

    var imageFile = form.querySelector('[data-image-file]')
    if (imageFile) {
        imageFile.addEventListener('change', function () {
            var file = imageFile.files[0]
            if (file) {
                state.imagePreview = URL.createObjectURL(file)
            } else {
                state.imagePreview = null
            }
            render()
        })
    }

    render()
}

// ---- Album Form ----
function initAlbumForm() {
    var form = document.querySelector('[data-component="album-form"]')
    if (!form) return

    var state = {
        coverMode: form.dataset.coverMode || 'upload',
        coverPreview: null,
        existingCover: form.dataset.existingCover || null
    }

    function render() {
        var coverBtns = form.querySelectorAll('[data-cover-toggle]')
        coverBtns.forEach(function (btn) {
            var mode = btn.getAttribute('data-cover-toggle')
            btn.className = 'px-3 py-1 rounded-lg text-xs font-medium transition-all' +
                (state.coverMode === mode ? ' bg-zinc-700 text-white' : ' text-zinc-500 hover:text-white')
        })

        var coverUpload = form.querySelector('[data-cover-section="upload"]')
        var coverUrl = form.querySelector('[data-cover-section="url"]')
        if (coverUpload) coverUpload.classList.toggle('hidden', state.coverMode !== 'upload')
        if (coverUrl) coverUrl.classList.toggle('hidden', state.coverMode !== 'url')

        var previewImg = form.querySelector('[data-cover-preview]')
        var existingImg = form.querySelector('[data-cover-existing]')
        var fallback = form.querySelector('[data-cover-fallback]')
        var hasPreview = !!state.coverPreview
        var hasExisting = !!state.existingCover && !hasPreview

        if (previewImg) {
            if (hasPreview) {
                previewImg.src = state.coverPreview
                previewImg.classList.remove('hidden')
            } else {
                previewImg.classList.add('hidden')
            }
        }
        if (existingImg) {
            if (hasExisting) {
                existingImg.src = state.existingCover
                existingImg.classList.remove('hidden')
            } else {
                existingImg.classList.add('hidden')
            }
        }
        if (fallback) fallback.classList.toggle('hidden', hasPreview || hasExisting)
    }

    form.querySelectorAll('[data-cover-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            state.coverMode = btn.getAttribute('data-cover-toggle')
            render()
        })
    })

    var coverFile = form.querySelector('[data-cover-file]')
    if (coverFile) {
        coverFile.addEventListener('change', function () {
            var file = coverFile.files[0]
            if (file) {
                state.coverPreview = URL.createObjectURL(file)
            } else {
                state.coverPreview = null
            }
            render()
        })
    }

    render()
}

// ---- Genre Form ----
function initGenreForm() {
    var form = document.querySelector('[data-component="genre-form"]')
    if (!form) return

    var colorInput = form.querySelector('[data-color-input]')
    var colorPicker = form.querySelector('[data-color-picker]')
    var colorSwatch = form.querySelector('[data-color-swatch]')

    function updateColor(val) {
        if (colorInput) colorInput.value = val
        if (colorPicker) colorPicker.value = val
        if (colorSwatch) colorSwatch.style.backgroundColor = val
    }

    if (colorPicker) {
        colorPicker.addEventListener('input', function () {
            updateColor(colorPicker.value)
        })
    }
    if (colorInput) {
        colorInput.addEventListener('input', function () {
            updateColor(colorInput.value)
        })
    }

    var state = {
        imageMode: form.dataset.imageMode || 'upload',
        imagePreview: null,
        existingImage: form.dataset.existingImage || null
    }

    function render() {
        var imgBtns = form.querySelectorAll('[data-image-toggle]')
        imgBtns.forEach(function (btn) {
            var mode = btn.getAttribute('data-image-toggle')
            btn.className = 'px-3 py-1 rounded-lg text-xs font-medium transition-all' +
                (state.imageMode === mode ? ' bg-zinc-700 text-white' : ' text-zinc-500 hover:text-white')
        })

        var imgUpload = form.querySelector('[data-image-section="upload"]')
        var imgUrl = form.querySelector('[data-image-section="url"]')
        if (imgUpload) imgUpload.classList.toggle('hidden', state.imageMode !== 'upload')
        if (imgUrl) imgUrl.classList.toggle('hidden', state.imageMode !== 'url')

        var previewImg = form.querySelector('[data-image-preview]')
        var existingImg = form.querySelector('[data-image-existing]')
        var fallback = form.querySelector('[data-image-fallback]')
        var hasPreview = !!state.imagePreview
        var hasExisting = !!state.existingImage && !hasPreview

        if (previewImg) {
            if (hasPreview) {
                previewImg.src = state.imagePreview
                previewImg.classList.remove('hidden')
            } else {
                previewImg.classList.add('hidden')
            }
        }
        if (existingImg) {
            if (hasExisting) {
                existingImg.classList.remove('hidden')
            } else {
                existingImg.classList.add('hidden')
            }
        }
        if (fallback) fallback.classList.toggle('hidden', hasPreview || hasExisting)
    }

    form.querySelectorAll('[data-image-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            state.imageMode = btn.getAttribute('data-image-toggle')
            render()
        })
    })

    var imageFile = form.querySelector('[data-image-file]')
    if (imageFile) {
        imageFile.addEventListener('change', function () {
            var file = imageFile.files[0]
            if (file) {
                state.imagePreview = URL.createObjectURL(file)
            } else {
                state.imagePreview = null
            }
            render()
        })
    }

    render()
}
