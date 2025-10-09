<x-layouts.app :title="__('CCTV')">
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
            min-height: calc(100vh - 200px);
            flex-direction: column;
            margin-top: 1rem;
            width: 100%; /* Ensure it takes full width of the content area */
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
            border-radius: 8px;
            width: 100%; /* Ensure it takes full width */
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
            margin-top: 1rem;
            border-radius: 8px;
            background: white;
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

        /**
         * Fetch CCTV data from the server
         * Populates the CCTVs array and updates the UI
         */
        async function fetchCCTVData() {
            try {
                const response = await fetch('/api/cctvs');
                const data = await response.json();

                // Store data globally
                cctvs = data.cctvs || [];
                buildings = data.buildings || [];

                // Update UI
                populateFilters();
                updateCCTVList();
                updateStatistics();

                // Apply URL filters if present
                if (buildingId) {
                    document.getElementById('building-filter').value = buildingId;
                    filterCCTVs();
                }
            } catch (error) {
                console.error('Error fetching CCTV data:', error);
                document.getElementById('cctv-list').innerHTML =
                    '<div class="no-cctvs">Error loading CCTVs. Please try again later.</div>';
            }
        }

        /**
         * Populate building and room filter dropdowns
         */
        function populateFilters() {
            const buildingFilter = document.getElementById('building-filter');
            const roomFilter = document.getElementById('room-filter');

            // Clear existing options
            buildingFilter.innerHTML = '<option value="">All Buildings</option>';
            roomFilter.innerHTML = '<option value="">All Rooms</option>';

            // Populate buildings
            buildings.forEach(building => {
                const option = document.createElement('option');
                option.value = building.id;
                option.textContent = building.name;
                buildingFilter.appendChild(option);
            });
        }

        /**
         * Set up event listeners for filter controls
         */
        function setupFilters() {
            document.getElementById('building-filter').addEventListener('change', function() {
                selectedBuilding = this.value;
                filterCCTVs();
            });

            document.getElementById('room-filter').addEventListener('change', function() {
                selectedRoom = this.value;
                filterCCTVs();
            });

            document.getElementById('status-filter').addEventListener('change', filterCCTVs);
        }

        /**
         * Filter CCTVs based on selected filters
         */
        function filterCCTVs() {
            const buildingFilter = document.getElementById('building-filter').value;
            const roomFilter = document.getElementById('room-filter').value;
            const statusFilter = document.getElementById('status-filter').value;

            let filteredCCTVs = cctvs;

            // Apply building filter
            if (buildingFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv =>
                    cctv.building_id == buildingFilter);
            }

            // Apply room filter
            if (roomFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv =>
                    cctv.room_id == roomFilter);
            }

            // Apply status filter
            if (statusFilter) {
                filteredCCTVs = filteredCCTVs.filter(cctv =>
                    cctv.status === statusFilter);
            }

            // Update display
            updateCCTVList(filteredCCTVs);
            updateStatistics(filteredCCTVs);
        }

        /**
         * Update the CCTV list display
         * @param {Array} cctvList - Array of CCTVs to display (optional, uses all CCTVs if not provided)
         */
        function updateCCTVList(cctvList = null) {
            const list = cctvList || cctvs;
            const container = document.getElementById('cctv-list');

            if (list.length === 0) {
                container.innerHTML = '<div class="no-cctvs">No CCTVs found matching the current filters.</div>';
                return;
            }

            container.innerHTML = list.map(cctv => `
                <div class="cctv-card">
                    <div class="cctv-header">
                        <div class="cctv-name">${cctv.name || 'Unnamed CCTV'}</div>
                        <div class="cctv-location">${cctv.location || 'Unknown location'}</div>
                    </div>
                    <div class="cctv-body">
                        <div class="cctv-status-container">
                            <span class="cctv-status status-${cctv.status}">
                                ${cctv.status.charAt(0).toUpperCase() + cctv.status.slice(1)}
                            </span>
                        </div>
                        <div class="cctv-actions">
                            <button class="btn-live" onclick="startStream(${cctv.id})">
                                Live Stream
                            </button>
                            <button class="btn-refresh" onclick="refreshStream(${cctv.id})">
                                Refresh
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        /**
         * Update statistics display
         * @param {Array} cctvList - Array of CCTVs to calculate statistics for (optional, uses all CCTVs if not provided)
         */
        function updateStatistics(cctvList = null) {
            const list = cctvList || cctvs;

            // Calculate counts
            const totalCount = list.length;
            const onlineCount = list.filter(c => c.status === 'online').length;
            const offlineCount = list.filter(c => c.status === 'offline').length;
            const maintCount = list.filter(c => c.status === 'maintenance').length;

            // Update UI
            document.getElementById('total-count').textContent = totalCount;
            document.getElementById('online-count').textContent = onlineCount;
            document.getElementById('offline-count').textContent = offlineCount;
            document.getElementById('maint-count').textContent = maintCount;
        }

        /**
         * Start streaming for a CCTV
         * @param {number} cctvId - ID of the CCTV to stream
         */
        async function startStream(cctvId) {
            try {
                const response = await fetch(`/stream/${cctvId}/start`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.hls) {
                    // Open stream in new window/tab
                    const streamWindow = window.open('', '_blank');
                    streamWindow.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>CCTV Stream</title>
                            <style>
                                body { margin: 0; padding: 0; background: #000; }
                                video { width: 100vw; height: 100vh; object-fit: contain; }
                            </style>
                        </head>
                        <body>
                            <video src="${data.hls}" controls autoplay></video>
                        </body>
                        </html>
                    `);
                } else {
                    alert('Failed to start stream. Please try again.');
                }
            } catch (error) {
                console.error('Error starting stream:', error);
                alert('Error starting stream. Please try again.');
            }
        }

        /**
         * Refresh stream for a CCTV
         * @param {number} cctvId - ID of the CCTV to refresh
         */
        async function refreshStream(cctvId) {
            try {
                // Just reload the data
                await fetchCCTVData();
                alert('CCTV data refreshed successfully.');
            } catch (error) {
                console.error('Error refreshing stream:', error);
                alert('Error refreshing data. Please try again.');
            }
        }
    </script>
</x-layouts.app>
