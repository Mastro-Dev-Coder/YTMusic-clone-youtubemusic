var App = {
    queueOpen: false,
    playQueue: [],
    currentTrack: null,
    currentTrackIndex: -1,
    isPlaying: false,
    progress: 0,
    duration: 0,
    currentTime: '0:00',
    volume: 80,
    muted: false,
    shuffle: false,
    repeat: 'none',
    relatedTracks: null,
    audio: new Audio(),

    init() {
        console.log('[App] init')
        var self = this

        var saved = sessionStorage.getItem('playerState')
        if (saved) {
            try {
                var state = JSON.parse(saved)
                sessionStorage.removeItem('playerState')
                if (state.currentTrack && state.playQueue && state.playQueue.length > 0) {
                    this.playQueue = state.playQueue
                    this.currentTrackIndex = state.currentTrackIndex
                    this.currentTrack = state.currentTrack
                    this.volume = state.volume != null ? state.volume : 80
                    this.muted = state.muted || false
                    this.shuffle = state.shuffle || false
                    this.repeat = state.repeat || 'none'
                    this.relatedTracks = state.relatedTracks || null
                    this.audio.src = this.trackUrl(state.currentTrack)
                    this.audio.volume = this.muted ? 0 : this.volume / 100
                    var seekTime = state.currentTime || 0
                    if (state.isPlaying) {
                        var playAfterLoad = function () {
                            self.audio.removeEventListener('canplay', playAfterLoad)
                            if (seekTime > 0) self.audio.currentTime = seekTime
                            self.audio.play().then(function () {
                                self.isPlaying = true
                                self.render()
                            }).catch(function (err) {
                                console.warn('[App] restore play rejected', err)
                                self.isPlaying = false
                                self.render()
                            })
                        }
                        self.audio.addEventListener('canplay', playAfterLoad)
                        if (self.audio.readyState >= 2) {
                            self.audio.removeEventListener('canplay', playAfterLoad)
                            if (seekTime > 0) self.audio.currentTime = seekTime
                            self.audio.play().then(function () {
                                self.isPlaying = true
                                self.render()
                            }).catch(function (err) {
                                console.warn('[App] restore play rejected', err)
                                self.isPlaying = false
                                self.render()
                            })
                        }
                    } else {
                        self.audio.addEventListener('canplay', function () {
                            if (seekTime > 0) self.audio.currentTime = seekTime
                        })
                        self.isPlaying = false
                        self.render()
                    }
                }
            } catch (e) {
                console.warn('[App] error restoring player state', e)
            }
        }

        this.audio.addEventListener('timeupdate', function () {
            self.progress = (self.audio.currentTime / self.audio.duration) * 100 || 0
            self.currentTime = self.formatTime(self.audio.currentTime)
            self.duration = self.formatTime(self.audio.duration)
            self.updateProgress()
        })
        this.audio.addEventListener('ended', function () { self.next() })
        this.audio.addEventListener('loadedmetadata', function () {
            self.duration = self.formatTime(self.audio.duration)
            self.updateProgress()
        })
        this.audio.addEventListener('error', function () {
            console.error('[App] audio error', self.audio.error)
        })
        this.audio.volume = this.volume / 100
        this.bindEvents()
        this.render()
        console.log('[App] init complete')
    },

    bindEvents() {
        var self = this
        on('#player-play', 'click', function () { self.togglePlay() })
        on('#player-prev', 'click', function () { self.prev() })
        on('#player-next', 'click', function () { self.next() })
        on('#player-shuffle', 'click', function () { self.toggleShuffle() })
        on('#player-repeat', 'click', function () { self.toggleRepeat() })
        on('#player-progress', 'click', function (e) { self.seek(e) })
        on('#player-volume-bar', 'click', function (e) { self.setVolume(e) })
        on('#player-volume-btn', 'click', function () { self.toggleMute() })
        on('#player-like', 'click', function () {
            if (self.currentTrack) self.likeTrack(self.currentTrack.id)
        })
        on('#player-queue-btn', 'click', function () {
            self.queueOpen = !self.queueOpen
            self.renderQueuePanel()
        })
        on('#queue-close', 'click', function () {
            self.queueOpen = false
            self.renderQueuePanel()
        })
        on('#queue-clear', 'click', function () {
            self.playQueue = []
            self.queueOpen = false
            self.render()
        })
    },

    playTrack(track, queue) {
        console.log('[App] playTrack', track ? track.title : null)
        if (!track || !track.file_path) {
            console.warn('[App] playTrack: invalid track', track)
            this.currentTrack = null
            this.isPlaying = false
            this.render()
            return
        }
        if (queue && queue.length > 0) {
            this.playQueue = queue.slice()
            this.currentTrackIndex = queue.findIndex(function (t) { return t.id === track.id })
        } else if (!this.playQueue.find(function (t) { return t.id === track.id })) {
            this.playQueue.push(track)
            this.currentTrackIndex = this.playQueue.length - 1
        } else {
            this.currentTrackIndex = this.playQueue.findIndex(function (t) { return t.id === track.id })
        }
        this.currentTrack = this.playQueue[this.currentTrackIndex]
        this.audio.src = this.trackUrl(this.currentTrack)
        var self = this
        this.audio.play().then(function () {
            console.log('[App] audio play started')
        }).catch(function (err) {
            console.warn('[App] audio play rejected:', err)
            self.isPlaying = false
        })
        this.isPlaying = true
        this.queueOpen = true
        this.loadRelatedTracks()
        this.render()
    },

    loadRelatedTracks() {
        if (!this.currentTrack || !this.currentTrack.id) return
        var self = this
        fetch('/api/player/related/' + this.currentTrack.id)
            .then(function (r) { return r.json() })
            .then(function (related) {
                self.relatedTracks = related
                self.renderQueuePanel()
            })
            .catch(function (err) { console.warn('[App] loadRelatedTracks error', err) })
    },

    togglePlay() {
        if (!this.currentTrack) return
        if (this.isPlaying) {
            this.audio.pause()
        } else {
            var self = this
            this.audio.play().catch(function (err) { console.warn('[App] play resume rejected', err) })
        }
        this.isPlaying = !this.isPlaying
        this.updatePlayBtn()
    },

    next() {
        if (this.repeat === 'one') {
            this.audio.currentTime = 0
            var self = this
            this.audio.play().catch(function (err) { console.warn('[App] next repeat-one rejected', err) })
            return
        }
        if (this.currentTrackIndex < this.playQueue.length - 1) {
            this.currentTrackIndex++
        } else if (this.repeat === 'all') {
            this.currentTrackIndex = 0
        } else {
            this.isPlaying = false
            this.updatePlayBtn()
            return
        }
        this.currentTrack = this.playQueue[this.currentTrackIndex]
        if (!this.currentTrack || !this.currentTrack.file_path) { this.isPlaying = false; this.render(); return }
        this.audio.src = this.trackUrl(this.currentTrack)
        var self = this
        this.audio.play().catch(function (err) { console.warn('[App] next play rejected', err) })
        this.isPlaying = true
        this.loadRelatedTracks()
        this.render()
    },

    prev() {
        if (this.audio.currentTime > 3) {
            this.audio.currentTime = 0
            return
        }
        if (this.currentTrackIndex > 0) {
            this.currentTrackIndex--
            this.currentTrack = this.playQueue[this.currentTrackIndex]
            if (!this.currentTrack || !this.currentTrack.file_path) { this.isPlaying = false; this.render(); return }
            this.audio.src = this.trackUrl(this.currentTrack)
            var self = this
            this.audio.play().catch(function (err) { console.warn('[App] prev play rejected', err) })
            this.isPlaying = true
            this.loadRelatedTracks()
            this.render()
        }
    },

    seek: function (e) {
        var bar = e.currentTarget
        var rect = bar.getBoundingClientRect()
        var pos = (e.clientX - rect.left) / rect.width
        this.audio.currentTime = pos * this.audio.duration
    },

    setVolume: function (e) {
        var bar = e.currentTarget
        var rect = bar.getBoundingClientRect()
        this.volume = Math.round(((e.clientX - rect.left) / rect.width) * 100)
        this.audio.volume = this.volume / 100
        this.muted = this.volume === 0
        this.updateVolume()
    },

    toggleMute() {
        this.muted = !this.muted
        this.audio.volume = this.muted ? 0 : this.volume / 100
        this.updateVolume()
    },

    toggleShuffle() {
        this.shuffle = !this.shuffle
        if (this.shuffle && this.playQueue.length > 1) {
            var currentId = this.currentTrack && this.currentTrack.id
            var current = this.playQueue.splice(this.currentTrackIndex, 1)[0]
            var rest = this.playQueue.slice().sort(function () { return Math.random() - 0.5 })
            this.playQueue = [current].concat(rest)
            this.currentTrackIndex = 0
        }
        this.updateControls()
    },

    toggleRepeat() {
        var modes = ['none', 'all', 'one']
        var idx = modes.indexOf(this.repeat)
        this.repeat = modes[(idx + 1) % modes.length]
        this.updateControls()
    },

    removeFromQueue(index) {
        this.playQueue.splice(index, 1)
        if (this.playQueue.length === 0) {
            this.currentTrack = null
            this.isPlaying = false
            this.audio.pause()
            this.audio.src = ''
        } else if (this.currentTrackIndex >= index) {
            this.currentTrackIndex = Math.max(0, this.currentTrackIndex - 1)
            this.currentTrack = this.playQueue[this.currentTrackIndex]
        }
        this.render()
    },

    coverUrl: function (track) {
        if (!track || !track.cover) return ''
        var c = track.cover
        return c.startsWith('http') ? c : '/storage/' + c
    },

    trackUrl: function (track) {
        if (!track || !track.file_path) return ''
        return track.file_path.startsWith('http') ? track.file_path : '/storage/' + track.file_path
    },

    formatTime: function (seconds) {
        if (seconds == null || isNaN(seconds) || seconds === Infinity) return '0:00'
        var m = Math.floor(seconds / 60)
        var s = Math.floor(seconds % 60)
        return m + ':' + (s < 10 ? '0' : '') + s
    },

    likeTrack: function (trackId) {
        var self = this
        fetch('/library/like', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ track_id: trackId })
        })
        .then(function (r) { return r.json() })
        .then(function (data) {
            self.updateLikeBtn(data.liked, trackId)
        })
        .catch(function (err) { console.warn('[App] likeTrack error', err) })
    },

    checkLikeStatus: function (trackId) {
        var self = this
        fetch('/library/check', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ track_id: trackId })
        })
        .then(function (r) { return r.json() })
        .then(function (data) {
            self.updateLikeBtn(data.liked, trackId)
        })
        .catch(function (err) { console.warn('[App] checkLikeStatus error', err) })
    },

    updateLikeBtn: function (liked, trackId) {
        var outline = document.getElementById('like-outline')
        var filled = document.getElementById('like-filled')
        if (outline && filled) {
            if (liked) {
                outline.classList.add('hidden')
                filled.classList.remove('hidden')
            } else {
                outline.classList.remove('hidden')
                filled.classList.add('hidden')
            }
        }
        if (trackId) {
            var po = document.getElementById('like-outline-' + trackId)
            var pf = document.getElementById('like-filled-' + trackId)
            if (po && pf) {
                if (liked) {
                    po.classList.add('hidden')
                    pf.classList.remove('hidden')
                } else {
                    po.classList.remove('hidden')
                    pf.classList.add('hidden')
                }
            }
        }
    },

    saveAlbum: function (albumId) {
        fetch('/library/album/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ album_id: albumId })
        })
        .then(function (r) { return r.json() })
        .then(function (data) {
            var btn = document.getElementById('save-album-btn')
            if (!btn) return
            if (data.saved) {
                btn.classList.add('saved')
                btn.querySelector('.save-text').textContent = 'Saved'
                btn.querySelector('.save-icon').classList.add('text-red-500')
            } else {
                btn.classList.remove('saved')
                btn.querySelector('.save-text').textContent = 'Save'
                btn.querySelector('.save-icon').classList.remove('text-red-500')
            }
        })
        .catch(function (err) { console.warn('[App] saveAlbum error', err) })
    },

    checkSavedAlbum: function (albumId) {
        fetch('/library/album/check', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ album_id: albumId })
        })
        .then(function (r) { return r.json() })
        .then(function (data) {
            var btn = document.getElementById('save-album-btn')
            if (!btn) return
            if (data.saved) {
                btn.classList.add('saved')
                btn.querySelector('.save-text').textContent = 'Saved'
                btn.querySelector('.save-icon').classList.add('text-red-500')
            }
        })
        .catch(function (err) { console.warn('[App] checkSavedAlbum error', err) })
    },

    followArtist: function (artistId) {
        fetch('/library/artist/follow', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ artist_id: artistId })
        })
        .then(function (r) { return r.json() })
        .then(function (data) {
            var btn = document.getElementById('follow-artist-btn')
            if (!btn) return
            if (data.followed) {
                btn.classList.add('followed')
                btn.querySelector('.follow-text').textContent = 'Following'
                btn.querySelector('.follow-icon').classList.add('text-red-500')
            } else {
                btn.classList.remove('followed')
                btn.querySelector('.follow-text').textContent = 'Follow'
                btn.querySelector('.follow-icon').classList.remove('text-red-500')
            }
        })
        .catch(function (err) { console.warn('[App] followArtist error', err) })
    },

    checkFollowedArtist: function (artistId) {
        fetch('/library/artist/check', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ artist_id: artistId })
        })
        .then(function (r) { return r.json() })
        .then(function (data) {
            var btn = document.getElementById('follow-artist-btn')
            if (!btn) return
            if (data.followed) {
                btn.classList.add('followed')
                btn.querySelector('.follow-text').textContent = 'Following'
                btn.querySelector('.follow-icon').classList.add('text-red-500')
            }
        })
        .catch(function (err) { console.warn('[App] checkFollowedArtist error', err) })
    },

    render() {
        console.log('[App] render')
        this.updatePlayer()
        this.updatePlayBtn()
        this.updateProgress()
        this.updateVolume()
        this.updateControls()
        this.renderQueuePanel()
    },

    updatePlayer() {
        var coverImg = $('#player-cover-img')
        var coverFallback = $('#player-cover-fallback')
        var coverLink = $('#player-cover-link')
        var likeBtn = $('#player-like')
        var titleEl = $('#player-title')
        var artistEl = $('#player-artist')

        if (!this.currentTrack) {
            setText(titleEl, 'No track playing')
            setText(artistEl, 'Select a track to start')
            if (coverImg) coverImg.classList.add('hidden')
            if (coverFallback) coverFallback.classList.remove('hidden')
            if (coverLink) coverLink.href = '#'
            if (likeBtn) likeBtn.classList.add('hidden')
            return
        }

        var coverUrl = this.coverUrl(this.currentTrack)
        console.log('[App] coverUrl:', coverUrl)
        if (coverUrl && coverImg) {
            coverImg.src = coverUrl
            coverImg.classList.remove('hidden')
            if (coverFallback) coverFallback.classList.add('hidden')
        } else {
            if (coverImg) coverImg.classList.add('hidden')
            if (coverFallback) coverFallback.classList.remove('hidden')
        }
        if (coverLink && this.currentTrack.id) {
            coverLink.href = '/track/' + this.currentTrack.id
        }
        setText(titleEl, this.currentTrack.title || '')
        setText(artistEl, this.currentTrack.artist || '')
        if (likeBtn) {
            likeBtn.classList.remove('hidden')
            this.checkLikeStatus(this.currentTrack.id)
        }
    },

    updatePlayBtn() {
        var btn = $('#player-play')
        if (!btn) return
        var playIcon = btn.querySelector('[data-icon="play"]')
        var pauseIcon = btn.querySelector('[data-icon="pause"]')
        if (this.isPlaying) {
            if (playIcon) playIcon.classList.add('hidden')
            if (pauseIcon) pauseIcon.classList.remove('hidden')
        } else {
            if (playIcon) playIcon.classList.remove('hidden')
            if (pauseIcon) pauseIcon.classList.add('hidden')
        }
    },

    updateProgress() {
        setText('#player-current-time', this.currentTime)
        setText('#player-duration', this.duration)
        var fill = $('#player-progress-fill')
        if (fill) fill.style.width = this.progress + '%'
        var line = $('#player-progress-line')
        if (line) line.style.width = this.progress + '%'
    },

    updateVolume() {
        var fill = $('#player-volume-fill')
        if (fill) fill.style.width = this.volume + '%'
        var btn = $('#player-volume-btn')
        if (!btn) return
        var onIcon = btn.querySelector('[data-icon="volume-on"]')
        var offIcon = btn.querySelector('[data-icon="volume-off"]')
        if (this.muted || this.volume === 0) {
            if (onIcon) onIcon.classList.add('hidden')
            if (offIcon) offIcon.classList.remove('hidden')
        } else {
            if (onIcon) onIcon.classList.remove('hidden')
            if (offIcon) offIcon.classList.add('hidden')
        }
    },

    updateControls() {
        var shuffleBtn = $('#player-shuffle')
        if (shuffleBtn) {
            shuffleBtn.classList.toggle('text-red-400', this.shuffle)
            shuffleBtn.classList.toggle('text-zinc-400', !this.shuffle)
        }
        var repeatBtn = $('#player-repeat')
        if (repeatBtn) {
            var isActive = this.repeat !== 'none'
            repeatBtn.classList.toggle('text-red-400', isActive)
            repeatBtn.classList.toggle('text-zinc-400', !isActive)
            var oneIcon = repeatBtn.querySelector('[data-icon="repeat-one"]')
            var allIcon = repeatBtn.querySelector('[data-icon="repeat-all"]')
            if (oneIcon && allIcon) {
                oneIcon.classList.toggle('hidden', this.repeat !== 'one')
                allIcon.classList.toggle('hidden', this.repeat === 'one')
            }
        }
        var queueBtn = $('#player-queue-btn')
        if (queueBtn) {
            if (this.playQueue.length > 0) queueBtn.classList.remove('hidden')
            else queueBtn.classList.add('hidden')
            queueBtn.classList.toggle('text-red-400', this.queueOpen)
            queueBtn.classList.toggle('bg-zinc-800/50', this.queueOpen)
        }
    },

    renderQueuePanel() {
        var panel = $('#queue-panel')
        var content = $('#content')
        if (!panel) return

        var isTrackPage = document.body.hasAttribute('data-track-page')
        var shouldOpen = isTrackPage || (this.queueOpen && this.playQueue.length > 0)
        panel.style.transform = shouldOpen ? 'translateX(0)' : 'translateX(100%)'
        if (content) content.classList.toggle('with-queue', shouldOpen)

        var countEl = $('#queue-count')
        if (countEl) setText(countEl, this.playQueue.length + ' tracks')

        var nowPlaying = $('#queue-now-playing')
        if (nowPlaying) nowPlaying.classList.toggle('hidden', !this.currentTrack)

        if (this.currentTrack) {
            var coverUrl = this.coverUrl(this.currentTrack)
            var qCoverImg = $('#queue-np-cover')
            var qCoverFallback = $('#queue-np-cover-fallback')
            if (coverUrl && qCoverImg) {
                qCoverImg.src = coverUrl
                qCoverImg.classList.remove('hidden')
                if (qCoverFallback) qCoverFallback.classList.add('hidden')
            } else {
                if (qCoverImg) qCoverImg.classList.add('hidden')
                if (qCoverFallback) qCoverFallback.classList.remove('hidden')
            }
            setText('#queue-np-title', this.currentTrack.title || '')
            setText('#queue-np-artist', this.currentTrack.artist || '')
        }

        var list = $('#queue-list')
        if (!list) return
        list.innerHTML = ''
        var self = this

        if (this.playQueue.length > 0) {
            var hdr = document.createElement('div')
            hdr.className = 'px-1 py-2 text-[10px] font-semibold text-zinc-500 uppercase tracking-wider'
            hdr.textContent = 'Up Next'
            list.appendChild(hdr)
        }

        this.playQueue.forEach(function (track, index) {
            var isCurrent = self.currentTrack && self.currentTrack.id === track.id
            var item = document.createElement('div')
            item.className = 'flex items-center gap-3 p-2.5 rounded-xl hover:bg-zinc-800/40 transition-all group cursor-pointer' + (isCurrent ? ' bg-zinc-800/60' : '')
            item.draggable = true
            item.setAttribute('data-qi', index)
            item.addEventListener('dragstart', function (e) {
                e.dataTransfer.effectAllowed = 'move'
                e.dataTransfer.setData('text/plain', this.getAttribute('data-qi'))
                this.style.opacity = '0.5'
            })
            item.addEventListener('dragend', function () { this.style.opacity = '' })
            item.addEventListener('dragover', function (e) {
                e.preventDefault()
                e.dataTransfer.dropEffect = 'move'
                this.style.borderTop = '2px solid rgba(239,68,68,0.5)'
            })
            item.addEventListener('dragleave', function () { this.style.borderTop = '' })
            item.addEventListener('drop', function (e) {
                e.preventDefault()
                this.style.borderTop = ''
                var from = parseInt(e.dataTransfer.getData('text/plain'))
                var to = parseInt(this.getAttribute('data-qi'))
                if (from === to) return
                var moved = self.playQueue.splice(from, 1)[0]
                self.playQueue.splice(to, 0, moved)
                if (self.currentTrackIndex === from) {
                    self.currentTrackIndex = to
                } else if (from < self.currentTrackIndex && to >= self.currentTrackIndex) {
                    self.currentTrackIndex--
                } else if (from > self.currentTrackIndex && to <= self.currentTrackIndex) {
                    self.currentTrackIndex++
                }
                self.renderQueuePanel()
            })
            item.addEventListener('click', function () { self.playTrack(track, self.playQueue) })

            var cv = self.coverUrl(track)
            if (cv) {
                var img = document.createElement('img')
                img.src = cv
                img.className = 'w-10 h-10 rounded-lg object-cover flex-shrink-0'
                item.appendChild(img)
            } else {
                var fb = document.createElement('div')
                fb.className = 'w-10 h-10 rounded-lg bg-zinc-800 flex items-center justify-center flex-shrink-0'
                fb.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><path d="M9 19a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm12-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" stroke="currentColor" stroke-width="1.5"/><path d="M9 19V8m12 9V6" stroke="currentColor" stroke-width="1.5" opacity=".5"/><path d="m15.735 3.755-4 1.333c-1.32.44-1.98.66-2.357 1.184S9 7.492 9 8.882V12l12-4v-.45c0-2.533 0-3.8-.83-4.398-.831-.599-2.032-.198-4.435.603Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>'
                item.appendChild(fb)
            }

            var info = document.createElement('div')
            info.className = 'min-w-0 flex-1'
            info.innerHTML = '<p class="text-sm font-medium truncate ' + (isCurrent ? 'text-red-400' : 'text-white') + '">' + escHtml(track.title || '') + '</p><p class="text-[11px] text-zinc-500 truncate">' + escHtml(track.artist || '') + '</p>'
            item.appendChild(info)

            var dur = document.createElement('span')
            dur.className = 'text-[10px] text-zinc-600 tabular-nums font-medium'
            dur.textContent = track.duration_formatted || '0:00'
            item.appendChild(dur)

            var rm = document.createElement('button')
            rm.className = 'text-zinc-600 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-all p-1.5 rounded-lg hover:bg-zinc-700/50'
            rm.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" opacity=".5"/><path d="m14.5 9.5-5 5m0-5 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>'
            rm.addEventListener('click', function (e) { e.stopPropagation(); self.removeFromQueue(index) })
            item.appendChild(rm)
            list.appendChild(item)
        })

        if (self.relatedTracks && self.relatedTracks.length > 0) {
            var sep = document.createElement('div')
            sep.className = 'border-t border-zinc-800/20 my-3'
            list.appendChild(sep)
            var rh = document.createElement('div')
            rh.className = 'px-1 py-2 text-[10px] font-semibold text-zinc-500 uppercase tracking-wider'
            rh.textContent = 'Recommended'
            list.appendChild(rh)
            self.relatedTracks.forEach(function (track) {
                var inQ = self.playQueue.some(function (t) { return t.id === track.id })
                var item = document.createElement('div')
                item.className = 'flex items-center gap-3 p-2.5 rounded-xl hover:bg-zinc-800/40 transition-all group cursor-pointer' + (inQ ? ' opacity-50' : '')
                item.addEventListener('click', function () { if (!inQ) { self.playQueue.push(track); self.renderQueuePanel() } })
                var cv = self.coverUrl(track)
                if (cv) {
                    var img = document.createElement('img')
                    img.src = cv
                    img.className = 'w-10 h-10 rounded-lg object-cover flex-shrink-0'
                    item.appendChild(img)
                } else {
                    var fb = document.createElement('div')
                    fb.className = 'w-10 h-10 rounded-lg bg-zinc-800 flex items-center justify-center flex-shrink-0'
                    fb.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><path d="M9 19a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm12-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" stroke="currentColor" stroke-width="1.5"/><path d="M9 19V8m12 9V6" stroke="currentColor" stroke-width="1.5" opacity=".5"/><path d="m15.735 3.755-4 1.333c-1.32.44-1.98.66-2.357 1.184S9 7.492 9 8.882V12l12-4v-.45c0-2.533 0-3.8-.83-4.398-.831-.599-2.032-.198-4.435.603Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>'
                    item.appendChild(fb)
                }
                var info = document.createElement('div')
                info.className = 'min-w-0 flex-1'
                info.innerHTML = '<p class="text-sm font-medium truncate text-zinc-300">' + escHtml(track.title || '') + '</p><p class="text-[11px] text-zinc-500 truncate">' + escHtml(track.artist || '') + (inQ ? ' (in queue)' : '') + '</p>'
                item.appendChild(info)
                var icon = document.createElement('button')
                icon.className = 'text-zinc-400 hover:text-white p-1.5 rounded-lg hover:bg-zinc-700/50 transition-all'
                icon.innerHTML = inQ
                    ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M9 12h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" opacity=".5"/></svg>'
                    : '<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 8v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 12h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" opacity=".5"/></svg>'
                icon.addEventListener('click', function (e) { e.stopPropagation(); if (!inQ) { self.playQueue.push(track); self.renderQueuePanel() } })
                item.appendChild(icon)
                list.appendChild(item)
            })
        }

        if (this.playQueue.length === 0 && (!self.relatedTracks || self.relatedTracks.length === 0)) {
            list.innerHTML = '<div class="flex flex-col items-center justify-center py-12 text-center"><div class="w-10 h-10 bg-zinc-800/40 rounded-xl flex items-center justify-center mb-2"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><path d="M22 6.5H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M22 10.5H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path opacity=".5" d="M14 19c0 1.6569-1.3431 3-3 3s-3-1.3431-3-3 1.3431-3 3-3 3 1.3431 3 3Z" stroke="currentColor" stroke-width="1.5"/><path d="M14 18V4l6-2v14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 6v14.5c0 .8284-.6716 1.5-1.5 1.5S1 21.3284 1 20.5 1.6716 19 2.5 19 4 19.6716 4 20.5V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 6c0 .8284.6716 1.5 1.5 1.5S7 6.8284 7 6 6.3284 4.5 5.5 4.5 4 5.1716 4 6Z" stroke="currentColor" stroke-width="1.5"/></svg></div><p class="text-sm text-zinc-500">Queue is empty</p><p class="text-xs text-zinc-600 mt-1">Play a track to get started</p></div>'
        }
    }
}

window.App = App

function $(selector) { return document.querySelector(selector) }
function on(selector, event, fn) {
    var el = typeof selector === 'string' ? document.querySelector(selector) : selector
    if (el) el.addEventListener(event, fn)
}
function setText(selector, text) {
    var el = typeof selector === 'string' ? document.querySelector(selector) : selector
    if (el) el.textContent = text
}
function escHtml(str) {
    var div = document.createElement('div')
    div.textContent = str
    return div.innerHTML
}

window.queueTrackFromCard = function (el) {
    try {
        var track = JSON.parse(el.dataset.track)
        console.log('[App] queueTrackFromCard', track.title)
        if (track && track.file_path) {
            window.App.playTrack(track)
        } else {
            console.warn('[App] queueTrackFromCard: no file_path', track)
        }
    } catch (e) {
        console.error('[App] queueTrackFromCard error', e, el.dataset.track)
    }
}
window.playAll = function (el) {
    try {
        var tracks = JSON.parse(el.dataset.tracks)
        console.log('[App] playAll', tracks.length, 'tracks')
        if (tracks.length > 0) window.App.playTrack(tracks[0], tracks)
    } catch (e) {
        console.error('[App] playAll error', e, el.dataset.tracks)
    }
}
window.addEventListener('beforeunload', function () {
    var app = window.App
    if (app && app.currentTrack) {
        sessionStorage.setItem('playerState', JSON.stringify({
            playQueue: app.playQueue,
            currentTrackIndex: app.currentTrackIndex,
            currentTrack: app.currentTrack,
            currentTime: app.audio.currentTime,
            isPlaying: app.isPlaying,
            volume: app.volume,
            muted: app.muted,
            shuffle: app.shuffle,
            repeat: app.repeat,
            relatedTracks: app.relatedTracks
        }))
    }
})

window.getApp = function () { return window.App }

function initCarousels() {
    document.querySelectorAll('.carousel-wrapper').forEach(function (wrapper) {
        var container = wrapper.querySelector('.carousel')
        var prevBtn = wrapper.querySelector('.carousel-btn-prev')
        var nextBtn = wrapper.querySelector('.carousel-btn-next')
        if (!container || !prevBtn || !nextBtn) return

        function updateButtons() {
            var atStart = container.scrollLeft <= 4
            var atEnd = container.scrollLeft >= container.scrollWidth - container.clientWidth - 4
            wrapper.classList.toggle('at-start', atStart)
            wrapper.classList.toggle('at-end', atEnd)
        }

        container.addEventListener('scroll', updateButtons)
        updateButtons()

        prevBtn.addEventListener('click', function (e) {
            e.stopPropagation()
            var child = container.children[0]
            var step = child ? child.offsetWidth + 16 : 200
            container.scrollBy({ left: -step, behavior: 'smooth' })
        })

        nextBtn.addEventListener('click', function (e) {
            e.stopPropagation()
            var child = container.children[0]
            var step = child ? child.offsetWidth + 16 : 200
            container.scrollBy({ left: step, behavior: 'smooth' })
        })

        var isDragging = false
        var startX = 0
        var scrollLeft = 0

        container.addEventListener('mousedown', function (e) {
            isDragging = true
            startX = e.pageX - container.offsetLeft
            scrollLeft = container.scrollLeft
            container.style.scrollBehavior = 'auto'
        })

        container.addEventListener('mouseleave', function () {
            isDragging = false
            container.style.scrollBehavior = 'smooth'
        })

        container.addEventListener('mouseup', function () {
            isDragging = false
            container.style.scrollBehavior = 'smooth'
        })

        container.addEventListener('mousemove', function (e) {
            if (!isDragging) return
            e.preventDefault()
            var x = e.pageX - container.offsetLeft
            var walk = (x - startX) * 1.5
            container.scrollLeft = scrollLeft - walk
        })

        container.addEventListener('touchstart', function (e) {
            startX = e.touches[0].pageX - container.offsetLeft
            scrollLeft = container.scrollLeft
            container.style.scrollBehavior = 'auto'
        }, { passive: true })

        container.addEventListener('touchend', function () {
            container.style.scrollBehavior = 'smooth'
        })
    })
}

function initDropdowns() {
    document.querySelectorAll('[data-dropdown]').forEach(function (dd) {
        var toggle = dd.querySelector('[data-dropdown-toggle]')
        var menu = dd.querySelector('[data-dropdown-menu]')
        if (!toggle || !menu) return
        toggle.addEventListener('click', function (e) { e.stopPropagation(); menu.classList.toggle('show') })
        document.addEventListener('click', function (e) { if (!dd.contains(e.target)) menu.classList.remove('show') })
    })
}

function initSidebar() {
    var sidebar = document.getElementById('sidebar')
    var sidebarToggle = document.getElementById('sidebar-toggle')
    var headerToggle = document.getElementById('header-sidebar-toggle')
    var body = document.body
    var overlay = document.createElement('div')
    overlay.id = 'sidebar-overlay'
    document.body.appendChild(overlay)

    function isOpen() {
        return body.getAttribute('data-sidebar-open') === 'true'
    }

    function toggle() {
        body.setAttribute('data-sidebar-open', isOpen() ? 'false' : 'true')
        localStorage.setItem('sidebar-open', isOpen() ? '1' : '0')
    }

    function closeMobile() {
        if (window.innerWidth < 1024) {
            body.setAttribute('data-sidebar-open', 'false')
            localStorage.setItem('sidebar-open', '0')
        }
    }

    var saved = localStorage.getItem('sidebar-open')
    if (saved !== null) {
        body.setAttribute('data-sidebar-open', saved === '1' ? 'true' : 'false')
    } else if (window.innerWidth < 1024) {
        body.setAttribute('data-sidebar-open', 'false')
    }

    if (sidebarToggle) sidebarToggle.addEventListener('click', toggle)
    if (headerToggle) headerToggle.addEventListener('click', toggle)
    overlay.addEventListener('click', closeMobile)

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) {
            overlay.classList.remove('active')
        }
    })
}

document.addEventListener('DOMContentLoaded', function () {
    console.log('[App] DOMContentLoaded')
    try {
        window.App.init()
        initCarousels()
        initDropdowns()
        initSidebar()
    } catch (e) {
        console.error('[App] init error', e)
    }
})
