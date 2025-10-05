<x-layouts.app :title="__('ATCS - CCTV Management')">
    <!--
        ATCS - CCTV Management System
        Organized Structure:
        1. Layout Container
        2. Header Section
        3. Main Content Area
           - Sidebar Filters
           - Statistics Panel
           - CCTV Grid Display
        4. Styles
        5. Scripts
    -->

    <!-- STYLES SECTION -->
    <style>
        /* === MAIN CONTAINER === */
        .atcs-container {
            display: flex;
            height: calc(100vh - 60px);
            flex-direction: column;
        }

        /* === HEADER STYLES === */
        .atcs-header {
            background: #1a3c6c;
            color: white;
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #2a5a9c;
        }

        .atcs-title {
            font-size: 18px;
            font-weight: bold;
        }

        .back-button {
            padding: 6px 12px;
            background: #2a5a9c;
            color: white;
            border: 1px solid #3a7ad9;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .back-button:hover {
            background: #3a7ad9;
        }

        /* === MAIN CONTENT LAYOUT === */
        .atcs-content {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        /* === SIDEBAR FILTERS === */
        .cctv-sidebar {
            width: 300px;
            background: #f5f7fa;
            border-right: 1px solid #dde1e7;
            overflow-y: auto;
            padding: 15px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-section {
            margin-bottom: 20px;
        }

        .sidebar-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1a3c6c;
            padding-bottom: 5px;
            border-bottom: 1px solid #dde1e7;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 10px;
        }

        .filter-label {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 5px;
            color: #333;
        }

        .filter-select {
            padding: 6px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
        }

        /* === MAIN PANEL === */
        .cctv-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* === STATISTICS PANEL === */
        .stats-panel {
            background: #f8fafc;
            border-bottom: 1px solid #dde1e7;
            padding: 10px 15px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .stat-card {
            background: white;
            border: 1px solid #dde1e7;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .stat-value {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .stat-label {
            font-size: 12px;
            color: #6c757d;
        }

        /* === CCTV CONTENT AREA === */
        .cctv-content {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }

        .cctv-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        /* === CCTV CARD STYLES === */
        .cctv-card {
            border: 1px solid #dde1e7;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            background: white;
            display: flex;
            flex-direction: column;
        }

        .cctv-header {
            background: #1a3c6c;
            color: white;
            padding: 10px 12px;
        }

        .cctv-name {
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cctv-location {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cctv-body {
            padding: 12px;
            flex-grow: 1;
        }

        .cctv-status-container {
            margin-bottom: 12px;
            text-align: center;
        }

        .cctv-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-online {
            background: #e8f5e9;
            color: #4caf50;
        }

        .status-offline {
            background: #ffebee;
            color: #f44336;
        }

        .status-maintenance {
            background: #fff3e0;
            color: #ff9800;
        }

        .cctv-actions {
            display: flex;
            gap: 8px;
        }

        .btn-live {
            flex: 1;
            padding: 8px;
            background: #1a3c6c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-live:hover {
            background: #2a5a9c;
        }

        .btn-refresh {
            flex: 1;
            padding: 8px;
            background: #2a5a9c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-refresh:hover {
            background: #3a7ad9;
        }

        /* === EMPTY STATE === */
        .no-cctvs {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            grid-column: 1 / -1;
        }

        /* === RESPONSIVE DESIGN === */
        @media (max-width: 992px) {
            .atcs-content {
                flex-direction: column;
            }

            .cctv-sidebar {
                width: 100%;
                height: 250px;
                border-right: none;
                border-bottom: 1px solid #dde1e7;
            }

            .cctv-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 576px) {
            .cctv-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <!-- CONTENT SECTION -->
    <div class="atcs-container">
        <!-- HEADER -->
        <div class="atcs-header">
            <div class="atcs-title">ATCS - CCTV Management System</div>
            <a href="/maps" class="back-button">Back to Maps</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="atcs-content">
            <!-- SIDEBAR FILTERS -->
            <div class="cctv-sidebar">
                <div class="sidebar-section">
                    <div class="sidebar-title">FILTERS</div>
                    <div class="filter-group">
                        <div class="filter-label">Building</div>
                        <select id="building-filter" class="filter-select">
                            <option value="">All Buildings</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <div class="filter-label">Room</div>
                        <select id="room-filter" class="filter-select">
                            <option value="">All Rooms</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <div class="filter-label">Status</div>
                        <select id="status-filter" class="filter-select">
                            <option value="">All Statuses</option>
                            <option value="online">Online</option>
                            <option value="offline">Offline</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- MAIN PANEL -->
            <div class="cctv-main">
                <!-- STATISTICS PANEL -->
                <div class="stats-panel">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-value" id="total-count">0</div>
                            <div class="stat-label">Total CCTVs</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value" id="online-count" style="color: #4caf50;">0</div>
                            <div class="stat-label">Online</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value" id="offline-count" style="color: #f44336;">0</div>
                            <div class="stat-label">Offline</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value" id="maint-count" style="color: #ff9800;">0</div>
                            <div class="stat-label">Maintenance</div>
                        </div>
                    </div>
                </div>

                <!-- CCTV CONTENT -->
                <div class="cctv-content">
                    <div id="cctv-list" class="cctv-grid">
                        <div class="no-cctvs">Loading CCTVs...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS SECTION -->
    <script>
        // === GLOBAL VARIABLES ===
        let cctvs = [];
        let buildings = [];
        let selectedBuilding = null;
        let selectedRoom = null;

        // === INITIALIZATION ===
        // Get URL parameters for filtering
        const urlParams = new URLSearchParams(window.location.search);
        const buildingId = urlParams.get('building');
        const roomId = urlParams.get('room');

        /**
         * Initialize the CCTV page when the DOM is loaded
         * Fetches data and sets up event listeners
         */
        document.addEventListener('DOMContentLoaded', function() {
            // Fetch CCTV data
            fetchCCTVData();

            // Setup filter events
            setupFilters();
        });

        // === DATA FETCHING ===
        /**
         * Fetch CCTV data from the server
         * Retrieves buildings, rooms, and CCTV information
         */
        async function fetchCCTVData() {
            try {
                // Fetch data from the map data endpoint
                const response = await fetch('/map-data');
                const data = await response.json();

                // Flatten CCTVs from buildings and rooms for easier handling
                cctvs = [];
                buildings = data.buildings;

                // Process building CCTVs
                data.buildings.forEach(building => {
                    // Add building CCTVs
                    if (building.cctvs) {
                        building.cctvs.forEach(cctv => {
                            cctvs.push({
                                ...cctv,
                                building: building,
                                room: null
                            });
                        });
                    }

                    // Add room CCTVs
                    if (building.rooms) {
                        building.rooms.forEach(room => {
                            if (room.cctvs) {
                                room.cctvs.forEach(cctv => {
                                    cctvs.push({
                                        ...cctv,
                                        building: building,
                                        room: room
                                    });
                                });
                            }
                        });
                    }
                });

                // Populate building filter dropdown
                populateBuildingFilter();

                // If building ID is specified in URL, select it
                if (buildingId) {
                    document.getElementById('building-filter').value = buildingId;
                    selectedBuilding = buildings.find(b => b.id == buildingId);
                    populateRoomFilter();

                    // If room ID is also specified, select it
                    if (roomId) {
                        document.getElementById('room-filter').value = roomId;
                        selectedRoom = selectedBuilding.rooms.find(r => r.id == roomId);
                    }
                }

                // Render CCTVs and update statistics
                renderCCTVs();
                updateStats();
            } catch (error) {
                console.error('Error fetching CCTV data:', error);
                document.getElementById('cctv-list').innerHTML = '<div class="no-cctvs">Error loading CCTVs</div>';
            }
        }

        // === FILTER POPULATION ===
        /**
         * Populate building filter dropdown
         * Fills the building filter with available buildings
         */
        function populateBuildingFilter() {
            const buildingFilter = document.getElementById('building-filter');
            buildingFilter.innerHTML = '<option value="">All Buildings</option>';

            buildings.forEach(building => {
                const option = document.createElement('option');
                option.value = building.id;
                option.textContent = building.name;
                buildingFilter.appendChild(option);
            });
        }

        /**
         * Populate room filter dropdown
         * Fills the room filter with rooms from the selected building
         */
        function populateRoomFilter() {
            const roomFilter = document.getElementById('room-filter');
            roomFilter.innerHTML = '<option value="">All Rooms</option>';

            if (selectedBuilding && selectedBuilding.rooms) {
                selectedBuilding.rooms.forEach(room => {
                    const option = document.createElement('option');
                    option.value = room.id;
                    option.textContent = room.name;
                    roomFilter.appendChild(option);
                });
            }
        }

        // === FILTER SETUP ===
        /**
         * Set up filter event listeners
         * Configures change handlers for all filter dropdowns
         */
        function setupFilters() {
            // Building filter change handler
            document.getElementById('building-filter').addEventListener('change', function() {
                const buildingId = this.value;
                selectedBuilding = buildingId ? buildings.find(b => b.id == buildingId) : null;
                selectedRoom = null;

                // Populate room filter based on selected building
                populateRoomFilter();

                // Reset room filter
                document.getElementById('room-filter').value = '';

                // Render filtered CCTVs
                renderCCTVs();
            });

            // Room filter change handler
            document.getElementById('room-filter').addEventListener('change', function() {
                const roomId = this.value;
                selectedRoom = roomId && selectedBuilding ?
                    selectedBuilding.rooms.find(r => r.id == roomId) : null;

                // Render filtered CCTVs
                renderCCTVs();
            });

            // Status filter change handler
            document.getElementById('status-filter').addEventListener('change', function() {
                // Render filtered CCTVs
                renderCCTVs();
            });
        }

        // === RENDERING FUNCTIONS ===
        /**
         * Render CCTV cards based on current filters
         * Displays CCTVs in a grid layout with one CCTV per card
         */
        function renderCCTVs() {
            const listContainer = document.getElementById('cctv-list');
            const buildingFilter = document.getElementById('building-filter').value;
            const roomFilter = document.getElementById('room-filter').value;
            const statusFilter = document.getElementById('status-filter').value;

            // Apply filters to CCTV data
            let filteredCCTVs = cctvs;

            // Filter by building
            if (buildingFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv => cctv.building.id == buildingFilter);
            }

            // Filter by room
            if (roomFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv => cctv.room && cctv.room.id == roomFilter);
            }

            // Filter by status
            if (statusFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv => cctv.status === statusFilter);
            }

            // Handle empty results
            if (filteredCCTVs.length === 0) {
                listContainer.innerHTML = '<div class="no-cctvs">No CCTVs found matching the selected filters</div>';
                return;
            }

            // Render CCTV cards in grid layout
            listContainer.innerHTML = filteredCCTVs.map(cctv => `
                <div class="cctv-card">
                    <div class="cctv-header">
                        <div class="cctv-name">${cctv.name}</div>
                        <div class="cctv-location">
                            ${cctv.building.name}${cctv.room ? ' - ' + cctv.room.name : ''}
                        </div>
                    </div>
                    <div class="cctv-body">
                        <div class="cctv-status-container">
                            <span class="cctv-status status-${cctv.status}">${cctv.status}</span>
                        </div>
                        <div class="cctv-actions">
                            <button class="btn-live" onclick="startLiveStream(${cctv.id})">Live Stream</button>
                            <button class="btn-refresh" onclick="refreshCCTV(${cctv.id})">Refresh</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // === STATISTICS FUNCTIONS ===
        /**
         * Update statistics display
         * Shows counts of total, online, offline, and maintenance CCTVs
         */
        function updateStats() {
            const buildingFilter = document.getElementById('building-filter').value;
            const roomFilter = document.getElementById('room-filter').value;
            const statusFilter = document.getElementById('status-filter').value;

            // Apply filters to CCTV data for statistics
            let filteredCCTVs = cctvs;

            // Filter by building
            if (buildingFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv => cctv.building.id == buildingFilter);
            }

            // Filter by room
            if (roomFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv => cctv.room && cctv.room.id == roomFilter);
            }

            // Filter by status
            if (statusFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv => cctv.status === statusFilter);
            }

            // Count statuses
            let total = filteredCCTVs.length;
            let online = filteredCCTVs.filter(c => c.status === 'online').length;
            let offline = filteredCCTVs.filter(c => c.status === 'offline').length;
            let maintenance = filteredCCTVs.filter(c => c.status === 'maintenance').length;

            // Update statistics display
            document.getElementById('total-count').textContent = total;
            document.getElementById('online-count').textContent = online;
            document.getElementById('offline-count').textContent = offline;
            document.getElementById('maint-count').textContent = maintenance;
        }

        // === LIVE STREAM FUNCTIONS ===
        /**
         * Start live stream for a CCTV camera
         * Opens a new window with the live stream interface
         * @param {number} cctvId - The ID of the CCTV camera
         */
        async function startLiveStream(cctvId) {
            try {
                // Send request to start the stream
                const response = await fetch(`/stream/${cctvId}/start`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.hls) {
                    // Create a new window for the live stream with enhanced UI
                    const streamWindow = window.open('', `cctv-stream-${cctvId}`, 'width=900,height=700,resizable=yes,scrollbars=yes');

                    // Write the enhanced live stream interface
                    streamWindow.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>ATCS Live Stream - CCTV ${cctvId}</title>
                            <style>
                                body {
                                    margin: 0;
                                    padding: 0;
                                    background: #000;
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                    overflow: hidden;
                                }
                                .video-container {
                                    width: 100vw;
                                    height: 100vh;
                                    display: flex;
                                    flex-direction: column;
                                }
                                .video-header {
                                    background: #1a3c6c;
                                    color: white;
                                    padding: 12px 20px;
                                    text-align: center;
                                    font-weight: bold;
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
                                }
                                .header-title {
                                    font-size: 18px;
                                }
                                .header-controls {
                                    display: flex;
                                    gap: 10px;
                                }
                                .control-btn {
                                    background: #2a5a9c;
                                    color: white;
                                    border: none;
                                    padding: 8px 15px;
                                    border-radius: 4px;
                                    cursor: pointer;
                                    font-size: 14px;
                                    font-weight: 500;
                                    transition: background 0.2s;
                                }
                                .control-btn:hover {
                                    background: #3a7ad9;
                                }
                                .close-btn {
                                    background: #f44336;
                                    color: white;
                                    border: none;
                                    padding: 8px 15px;
                                    border-radius: 4px;
                                    cursor: pointer;
                                    font-size: 14px;
                                    font-weight: 500;
                                    transition: background 0.2s;
                                }
                                .close-btn:hover {
                                    background: #d32f2f;
                                }
                                .video-content {
                                    flex: 1;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    background: #000;
                                }
                                video {
                                    max-width: 100%;
                                    max-height: 100%;
                                    object-fit: contain;
                                }
                                .loading {
                                    color: white;
                                    font-size: 18px;
                                    text-align: center;
                                }
                                .error-message {
                                    color: #ff6b6b;
                                    text-align: center;
                                    padding: 20px;
                                    background: rgba(0,0,0,0.7);
                                    border-radius: 8px;
                                    max-width: 80%;
                                }
                            </style>
                        </head>
                        <body>
                            <div class="video-container">
                                <div class="video-header">
                                    <div class="header-title">ATCS Live Stream - CCTV ${cctvId}</div>
                                    <div class="header-controls">
                                        <button class="control-btn" onclick="toggleFullscreen()">Fullscreen</button>
                                        <button class="close-btn" onclick="window.close()">Close</button>
                                    </div>
                                </div>
                                <div class="video-content">
                                    <div class="loading" id="loading">Loading stream...</div>
                                    <video id="live-stream" style="display: none;" controls autoplay muted>
                                        <source src="${data.hls}" type="application/x-mpegURL">
                                        Your browser does not support the video tag.
                                    </video>
                                    <div class="error-message" id="error-message" style="display: none;">
                                        Error loading stream. Please try again.
                                    </div>
                                </div>
                            </div>
                            <script>
                                const video = document.getElementById('live-stream');
                                const loading = document.getElementById('loading');
                                const errorMessage = document.getElementById('error-message');

                                // Handle video loading
                                video.addEventListener('loadeddata', function() {
                                    loading.style.display = 'none';
                                    video.style.display = 'block';
                                    // Try to unmute and play
                                    video.muted = false;
                                    video.play().catch(function(error) {
                                        console.log('Autoplay failed:', error);
                                    });
                                });

                                // Handle video errors
                                video.addEventListener('error', function(e) {
                                    console.error('Video error:', e);
                                    loading.style.display = 'none';
                                    errorMessage.style.display = 'block';
                                });

                                // Handle network errors
                                video.addEventListener('stalled', function(e) {
                                    console.log('Video stalled:', e);
                                });

                                // Toggle fullscreen
                                function toggleFullscreen() {
                                    if (!document.fullscreenElement) {
                                        document.documentElement.requestFullscreen().catch(err => {
                                            console.log('Error attempting to enable fullscreen:', err);
                                        });
                                    } else {
                                        if (document.exitFullscreen) {
                                            document.exitFullscreen();
                                        }
                                    }
                                }

                                // Handle fullscreen changes
                                document.addEventListener('fullscreenchange', function() {
                                    if (document.fullscreenElement) {
                                        document.body.style.background = '#000';
                                    } else {
                                        document.body.style.background = '';
                                    }
                                });
                            </script>
                        </body>
                        </html>
                    `);
                    streamWindow.document.close();
                } else {
                    alert('Failed to start live stream');
                }
            } catch (error) {
                console.error('Error starting live stream:', error);
                alert('Error starting live stream: ' + error.message);
            }
        }

        // === REFRESH FUNCTIONS ===
        /**
         * Refresh a CCTV camera status
         * Simulates refreshing the camera connection
         * @param {number} cctvId - The ID of the CCTV camera
         */
        async function refreshCCTV(cctvId) {
            try {
                // Show refresh indicator
                const refreshBtn = event.target;
                const originalText = refreshBtn.textContent;
                refreshBtn.textContent = 'Refreshing...';
                refreshBtn.disabled = true;

                // In a real implementation, this would refresh the CCTV status
                // For now, we'll simulate a refresh with a delay
                await new Promise(resolve => setTimeout(resolve, 1000));

                // Reset button
                refreshBtn.textContent = originalText;
                refreshBtn.disabled = false;

                // Show success message
                alert('CCTV refreshed successfully');
            } catch (error) {
                console.error('Error refreshing CCTV:', error);
                alert('Error refreshing CCTV: ' + error.message);

                // Reset button on error
                const refreshBtn = event.target;
                refreshBtn.textContent = 'Refresh';
                refreshBtn.disabled = false;
            }
        }

        // === REAL-TIME UPDATES ===
        /**
         * Listen for CCTV status updates
         * Refreshes the CCTV data when status changes
         */
        window.addEventListener('cctv-status', function() {
            fetchCCTVData();
        });
    </script>
</x-layouts.app>
