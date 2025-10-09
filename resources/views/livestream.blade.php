<x-layouts.app :title="__('CCTV Live Stream')">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        html {
            height: 100%;
            perspective: 1000px;
        }

        body {
            background: linear-gradient(145deg, #f0f4f8, #e2e8f0);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* === MAIN CONTAINER === */
        .livestream-container {
            display: flex;
            min-height: calc(100vh - 200px);
            flex-direction: column;
            margin-top: 1rem;
            width: 100%;
            perspective: 1000px;
            padding: 0 1rem;
        }

        /* === HEADER STYLES === */
        .livestream-header {
            background: linear-gradient(145deg, #1a3c6c, #2a5a9c);
            color: white;
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #3a7ad9;
            border-radius: 8px;
            width: 100%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: translateZ(0);
            border: 1px solid #3a7ad9;
        }

        .livestream-title {
            font-size: 18px;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .back-button {
            padding: 6px 12px;
            background: linear-gradient(145deg, #2a5a9c, #3a7ad9);
            color: white;
            border: 1px solid #4a9aff;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transform: translateZ(0);
        }

        .back-button:hover {
            background: linear-gradient(145deg, #3a7ad9, #4a9aff);
            transform: translateY(-1px);
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        }

        .back-button:active {
            transform: translateY(1px);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* === MAIN CONTENT LAYOUT === */
        .livestream-content {
            display: flex;
            flex: 1;
            overflow: hidden;
            margin-top: 1rem;
            border-radius: 8px;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateZ(0);
            border: 1px solid #dde1e7;
        }

        /* === SIDEBAR FILTERS === */
        .livestream-sidebar {
            width: 300px;
            background: linear-gradient(145deg, #f5f7fa, #e2e8f0);
            border-right: 1px solid #dde1e7;
            overflow-y: auto;
            padding: 15px;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px 0 0 8px;
        }

        .sidebar-section {
            margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 6px;
            padding: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .sidebar-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1a3c6c;
            padding-bottom: 5px;
            border-bottom: 1px solid #dde1e7;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .cctv-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 6px;
            padding: 5px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .cctv-item {
            padding: 8px 12px;
            border: 1px solid #dde1e7;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transform: translateZ(0);
            position: relative;
        }

        .cctv-item:hover {
            background: #e3e9f2;
            border-color: #2a5a9c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .cctv-item.active {
            background: linear-gradient(145deg, #1a3c6c, #2a5a9c);
            color: white;
            border-color: #2a5a9c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .cctv-status {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 500;
            margin-left: 5px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            transform: translateZ(0);
        }

        .status-online {
            background: linear-gradient(145deg, #e8f5e9, #c8e6c9);
            color: #2e7d32;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .status-offline {
            background: linear-gradient(145deg, #ffebee, #ffcdd2);
            color: #c62828;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .status-maintenance {
            background: linear-gradient(145deg, #fff3e0, #ffe0b2);
            color: #ef6c00;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* === MAIN PANEL === */
        .livestream-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: linear-gradient(145deg, #ffffff, #f0f4f8);
            border-radius: 0 8px 8px 0;
        }

        /* === STREAM CONTROLS === */
        .stream-controls {
            background: linear-gradient(145deg, #f8fafc, #e0e7f0);
            border-bottom: 1px solid #dde1e7;
            padding: 10px 15px;
            display: flex;
            gap: 10px;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px 8px 0 0;
        }

        .control-button {
            padding: 8px 15px;
            background: linear-gradient(145deg, #1a3c6c, #2a5a9c);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: translateZ(0);
            position: relative;
        }

        .control-button:hover {
            background: linear-gradient(145deg, #2a5a9c, #3a7ad9);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }

        .control-button:active {
            transform: translateY(1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .control-button:disabled {
            background: #cccccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .record-duration {
            width: 80px;
            padding: 6px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
            transform: translateZ(0);
        }

        /* === VIDEO PLAYER === */
        .video-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #000;
            position: relative;
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .video-player {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 4px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .no-stream {
            color: white;
            text-align: center;
            padding: 20px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
            background: rgba(0, 0, 0, 0.7);
            border-radius: 8px;
            margin: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        /* === RECORDINGS PANEL === */
        .recordings-panel {
            background: linear-gradient(145deg, #f8fafc, #e0e7f0);
            border-top: 1px solid #dde1e7;
            padding: 10px 15px;
            max-height: 200px;
            overflow-y: auto;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 8px 8px;
        }

        .recordings-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1a3c6c;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .recordings-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 6px;
            padding: 5px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .recording-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px;
            background: white;
            border: 1px solid #dde1e7;
            border-radius: 6px;
            font-size: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            transform: translateZ(0);
        }

        .recording-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .recording-info {
            flex: 1;
            text-shadow: 0.5px 0.5px 1px rgba(0, 0, 0, 0.1);
        }

        .recording-actions {
            display: flex;
            gap: 5px;
            background: rgba(248, 250, 252, 0.7);
            border-radius: 4px;
            padding: 2px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .recording-button {
            padding: 4px 8px;
            background: linear-gradient(145deg, #2a5a9c, #3a7ad9);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transform: translateZ(0);
        }

        .recording-button:hover {
            background: linear-gradient(145deg, #3a7ad9, #4a9aff);
            transform: translateY(-1px);
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        }

        .recording-button:active {
            transform: translateY(1px);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* === RESPONSIVE DESIGN === */
        @media (max-width: 992px) {
            .livestream-content {
                flex-direction: column;
            }

            .livestream-sidebar {
                width: 100%;
                height: 250px;
                border-right: none;
                border-bottom: 1px solid #dde1e7;
            }
        }

        .no-cctvs {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.1);
        }

        .no-recordings {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-style: italic;
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="livestream-container">
        <!-- HEADER -->
        <div class="livestream-header">
            <div class="livestream-title"> Live Stream</div>
            <a href="/cctvs" class="back-button">Back to CCTV List</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="livestream-content">
            <!-- SIDEBAR - CCTV LIST -->
            <div class="livestream-sidebar">
                <div class="sidebar-section">
                    <div class="sidebar-title">CCTV CAMERAS</div>
                    <div id="cctv-list" class="cctv-list">
                        <div class="no-cctvs">Loading cameras...</div>
                    </div>
                </div>
            </div>

            <!-- MAIN PANEL -->
            <div class="livestream-main">
                <!-- STREAM CONTROLS -->
                <div class="stream-controls">
                    <button id="start-stream" class="control-button" disabled>
                        <i class="bx bx-play"></i> Start Stream
                    </button>
                    <button id="stop-stream" class="control-button" disabled>
                        <i class="bx bx-stop"></i> Stop Stream
                    </button>
                    <button id="take-snapshot" class="control-button" disabled>
                        <i class="bx bx-camera"></i> Screenshot
                    </button>
                    <button id="start-record" class="control-button" disabled>
                        <i class="bx bx-radio-circle"></i> Record
                    </button>
                    <input type="number" id="record-duration" class="record-duration" value="30" min="5" max="300">
                    <span>seconds</span>
                    <button id="stop-record" class="control-button" disabled>
                        <i class="bx bx-square"></i> Stop Recording
                    </button>
                </div>

                <!-- VIDEO PLAYER -->
                <div class="video-container">
                    <div id="no-stream" class="no-stream">
                        <p>Select a CCTV camera and start streaming to view live footage</p>
                    </div>
                    <video id="video-player" class="video-player" controls style="display: none;"></video>
                </div>

                <!-- RECORDINGS PANEL -->
                <div class="recordings-panel">
                    <div class="recordings-title">RECORDINGS & SCREENSHOTS</div>
                    <div id="recordings-list" class="recordings-list">
                        <div class="no-recordings">No recordings or screenshots yet</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // === GLOBAL VARIABLES ===
        let cctvs = [];
        let selectedCctv = null;
        let currentStreamUrl = null;
        let isRecording = false;
        let recordings = [];

        // === INITIALIZATION ===
        document.addEventListener('DOMContentLoaded', function() {
            // Fetch CCTV data
            fetchCCTVData().then(() => {
                // Check if a specific CCTV ID was passed in the URL
                const urlParams = new URLSearchParams(window.location.search);
                const cctvId = urlParams.get('cctv');

                if (cctvId) {
                    // Automatically select the CCTV if it exists
                    const cctv = cctvs.find(c => c.id == cctvId);
                    if (cctv) {
                        selectCCTV(parseInt(cctvId));
                    }
                }
            });

            // Setup event listeners
            setupEventListeners();
        });

        // === API FUNCTIONS ===
        async function fetchCCTVData() {
            try {
                const response = await fetch('/api/cctvs');
                const data = await response.json();

                cctvs = data.data || [];
                updateCCTVList();
            } catch (error) {
                console.error('Error fetching CCTV data:', error);
                document.getElementById('cctv-list').innerHTML =
                    '<div class="no-cctvs">Error loading cameras. Please try again later.</div>';
            }
        }

        async function startStream(cctvId) {
            try {
                const response = await fetch(`/api/cctvs/${cctvId}/start-stream`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success && data.data.hls_path) {
                    currentStreamUrl = data.data.hls_path;
                    playStream(data.data.hls_path);
                    updateControlButtons();
                    addRecordingItem('Stream started for ' + getSelectedCctvName(), 'stream');
                } else {
                    alert('Failed to start stream. Please try again.');
                }
            } catch (error) {
                console.error('Error starting stream:', error);
                alert('Error starting stream. Please try again.');
            }
        }

        async function stopStream() {
            if (!selectedCctv) return;

            try {
                await fetch(`/api/cctvs/${selectedCctv.id}/stop-stream`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                stopVideo();
                currentStreamUrl = null;
                updateControlButtons();
                addRecordingItem('Stream stopped for ' + getSelectedCctvName(), 'stream');
            } catch (error) {
                console.error('Error stopping stream:', error);
                alert('Error stopping stream. Please try again.');
            }
        }

        async function takeSnapshot() {
            if (!selectedCctv) return;

            try {
                const response = await fetch(`/stream/${selectedCctv.id}/snapshot`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.image) {
                    addRecordingItem('Screenshot taken', 'screenshot', data.image);
                    alert('Screenshot saved successfully!');
                } else {
                    alert('Failed to take screenshot. Please try again.');
                }
            } catch (error) {
                console.error('Error taking screenshot:', error);
                alert('Error taking screenshot. Please try again.');
            }
        }

        async function startRecording() {
            if (!selectedCctv || isRecording) return;

            const duration = parseInt(document.getElementById('record-duration').value) || 30;

            try {
                isRecording = true;
                updateControlButtons();

                const response = await fetch(`/stream/${selectedCctv.id}/record`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ seconds: duration })
                });

                const data = await response.json();

                if (data.video) {
                    addRecordingItem(`Recording (${duration}s)`, 'recording', data.video);
                    alert('Recording saved successfully!');
                } else {
                    alert('Failed to record video. Please try again.');
                }
            } catch (error) {
                console.error('Error recording video:', error);
                alert('Error recording video. Please try again.');
            } finally {
                isRecording = false;
                updateControlButtons();
            }
        }

        // === UI FUNCTIONS ===
        function updateCCTVList() {
            const container = document.getElementById('cctv-list');

            if (cctvs.length === 0) {
                container.innerHTML = '<div class="no-cctvs">No CCTV cameras found.</div>';
                return;
            }

            container.innerHTML = cctvs.map(cctv => `
                <div class="cctv-item ${selectedCctv && selectedCctv.id === cctv.id ? 'active' : ''}"
                     data-id="${cctv.id}">
                    <div>
                        ${cctv.name || 'Unnamed CCTV'}
                        <span class="cctv-status status-${cctv.status}">
                            ${cctv.status}
                        </span>
                    </div>
                    <div style="font-size: 11px; opacity: 0.8; margin-top: 3px;">
                        ${(cctv.building ? cctv.building.name : '') + (cctv.room ? ' / ' + cctv.room.name : '') || 'Unknown location'}
                    </div>
                </div>
            `).join('');

            // Add click event listeners to CCTV items
            document.querySelectorAll('.cctv-item').forEach(item => {
                item.addEventListener('click', function() {
                    const cctvId = parseInt(this.getAttribute('data-id'));
                    selectCCTV(cctvId);
                });
            });
        }

        function selectCCTV(cctvId) {
            selectedCctv = cctvs.find(c => c.id === cctvId) || null;

            // Update UI
            document.querySelectorAll('.cctv-item').forEach(item => {
                item.classList.remove('active');
            });

            if (selectedCctv) {
                document.querySelector(`.cctv-item[data-id="${selectedCctv.id}"]`).classList.add('active');
            }

            updateControlButtons();
        }

        function updateControlButtons() {
            const startBtn = document.getElementById('start-stream');
            const stopBtn = document.getElementById('stop-stream');
            const snapshotBtn = document.getElementById('take-snapshot');
            const recordBtn = document.getElementById('start-record');
            const stopRecordBtn = document.getElementById('stop-record');

            // Enable/disable buttons based on state
            const hasSelectedCctv = !!selectedCctv;
            const hasStream = !!currentStreamUrl;

            startBtn.disabled = !hasSelectedCctv || hasStream;
            stopBtn.disabled = !hasStream;
            snapshotBtn.disabled = !hasSelectedCctv;
            recordBtn.disabled = !hasSelectedCctv || isRecording;
            stopRecordBtn.disabled = !isRecording;
        }

        function playStream(url) {
            const videoPlayer = document.getElementById('video-player');
            const noStream = document.getElementById('no-stream');

            videoPlayer.src = url;
            videoPlayer.style.display = 'block';
            noStream.style.display = 'none';

            videoPlayer.play().catch(error => {
                console.error('Error playing video:', error);
            });
        }

        function stopVideo() {
            const videoPlayer = document.getElementById('video-player');
            const noStream = document.getElementById('no-stream');

            videoPlayer.pause();
            videoPlayer.src = '';
            videoPlayer.style.display = 'none';
            noStream.style.display = 'block';
        }

        function addRecordingItem(title, type, url = null) {
            const recordingsList = document.getElementById('recordings-list');

            // Remove "no recordings" message if present
            if (recordingsList.querySelector('.no-recordings')) {
                recordingsList.innerHTML = '';
            }

            const timestamp = new Date().toLocaleString();
            const recordingItem = document.createElement('div');
            recordingItem.className = 'recording-item';
            recordingItem.innerHTML = `
                <div class="recording-info">
                    <div><strong>${title}</strong></div>
                    <div>${timestamp}</div>
                </div>
                <div class="recording-actions">
                    ${url ? `<button class="recording-button view-btn" data-url="${url}">View</button>` : ''}
                </div>
            `;

            recordingsList.prepend(recordingItem);

            // Add event listener to view button
            if (url) {
                recordingItem.querySelector('.view-btn').addEventListener('click', function() {
                    if (type === 'screenshot') {
                        window.open(url, '_blank');
                    } else {
                        // For videos/streams, open in new tab
                        window.open(url, '_blank');
                    }
                });
            }
        }

        function getSelectedCctvName() {
            return selectedCctv ? selectedCctv.name || 'Unnamed CCTV' : 'Unknown CCTV';
        }

        function setupEventListeners() {
            document.getElementById('start-stream').addEventListener('click', function() {
                if (selectedCctv) {
                    startStream(selectedCctv.id);
                }
            });

            document.getElementById('stop-stream').addEventListener('click', function() {
                stopStream();
            });

            document.getElementById('take-snapshot').addEventListener('click', function() {
                takeSnapshot();
            });

            document.getElementById('start-record').addEventListener('click', function() {
                startRecording();
            });

            document.getElementById('stop-record').addEventListener('click', function() {
                // In a real implementation, you might want to implement actual stop recording functionality
                // For now, we'll just update the UI
                isRecording = false;
                updateControlButtons();
            });
        }
    </script>
</x-layouts.app>
