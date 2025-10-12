<x-layouts.app :title="__('Messages')">
    @push('styles')
    <style>
        /* Enhanced Dark WhatsApp Style Messages List */
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #0a0a0a, #111b21);
            color: #e0e0e0;
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
        }

        .messages-page-container {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 2rem);
            background: linear-gradient(135deg, #0a161c, #091217);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.6);
            max-width: 100%;
            margin: 10px;
            animation: fadeIn 0.5s ease-out;
            border: 1px solid rgba(42, 57, 66, 0.5);
            flex-shrink: 0;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sidebar-header {
            padding: 1.5rem 2rem;
            background: linear-gradient(90deg, #202c33, #1a2429);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            border-bottom: 1px solid #2a3942;
            z-index: 10;
            position: relative;
            animation: headerAppear 0.3s ease-out;
        }

        @keyframes headerAppear {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sidebar-header .title {
            font-size: 1.85rem;
            font-weight: 700;
            background: linear-gradient(90deg, #00a884, #25d366);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            letter-spacing: 0.5px;
            animation: titleGlow 3s infinite;
        }

        @keyframes titleGlow {
            0% {
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            }
            50% {
                text-shadow: 0 2px 8px rgba(0, 168, 132, 0.5);
            }
            100% {
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            }
        }

        .sidebar-header .action-icons {
            display: flex;
            gap: 1.5rem;
        }

        .sidebar-header .action-icons .icon-button {
            background: linear-gradient(135deg, #2a3942, #222f35);
            border: none;
            color: #8696a0;
            font-size: 1.75rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .sidebar-header .action-icons .icon-button:hover {
            color: #00a884;
            background: linear-gradient(135deg, #2a3942, #25343d);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 168, 132, 0.4);
        }

        .sidebar-header .action-icons .icon-button:active {
            transform: translateY(-1px) scale(1.02);
        }

        .sidebar-header .action-icons .icon-button::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 168, 132, 0.2) 0%, transparent 70%);
            transform: scale(0);
            transition: transform 0.5s ease;
        }

        .sidebar-header .action-icons .icon-button:hover::before {
            transform: scale(1);
        }

        .search-box {
            padding: 1.25rem 2rem;
            background: linear-gradient(135deg, #111b21, #0f181d);
            border-bottom: 1px solid #2a3942;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }

        .search-input-wrapper {
            position: relative;
            border-radius: 28px;
            background: linear-gradient(135deg, #202c33, #1a2429);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .search-input {
            width: 100%;
            padding: 1rem 1.25rem 1rem 3.75rem;
            border-radius: 28px;
            border: 2px solid transparent;
            background: transparent;
            color: #e0e0e0;
            font-size: 1.1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            box-shadow: none;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-input:focus {
            outline: none;
            border-color: #00a884;
            background: rgba(32, 44, 51, 0.7);
            box-shadow: 0 0 0 4px rgba(0, 168, 132, 0.3);
            transform: translateY(-2px);
        }

        .search-input::placeholder {
            color: #a0a0a0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-icon {
            position: absolute;
            left: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: #a0a0a0;
            font-size: 1.4rem;
        }

        .conversation-list {
            flex-grow: 1;
            overflow-y: auto;
            padding: 0;
            background: linear-gradient(135deg, #0a161c, #091217);
            gap: 0;
            padding-top: 0.5rem;
            animation: listAppear 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        @keyframes listAppear {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .conversation-item {
            display: flex;
            align-items: center;
            padding: 1.35rem 2rem;
            gap: 1.5rem;
            cursor: pointer;
            border-bottom: 1px solid rgba(42, 57, 66, 0.6);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            background: transparent;
            transform: translateZ(0);
            backface-visibility: hidden;
            min-height: 95px;
            flex-shrink: 0;
            margin: 0 0.75rem;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            animation: itemAppear 0.3s ease-out;
            animation-fill-mode: both;
            width: calc(100% - 1.5rem);
            box-sizing: border-box;
        }

        @keyframes itemAppear {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .conversation-item:hover {
            background: linear-gradient(90deg, rgba(42, 57, 66, 0.7), transparent);
            transform: translateX(10px);
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.3);
        }

        .conversation-item.highlighted {
            background: linear-gradient(90deg, rgba(42, 57, 66, 0.8), rgba(34, 47, 53, 0.8));
            border-left: 4px solid #00a884;
            box-shadow: 0 0 15px rgba(0, 168, 132, 0.3);
            position: relative;
        }

        .conversation-item.highlighted::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 12px;
            pointer-events: none;
            animation: glowPulse 2s infinite;
        }

        @keyframes glowPulse {
            0% {
                box-shadow: inset 0 0 5px rgba(0, 168, 132, 0.2);
            }
            50% {
                box-shadow: inset 0 0 15px rgba(0, 168, 132, 0.4);
            }
            100% {
                box-shadow: inset 0 0 5px rgba(0, 168, 132, 0.2);
            }
        }

        .conversation-item:last-child {
            border-bottom: none;
        }

        .conversation-avatar {
            position: relative;
            flex-shrink: 0;
        }

        .conversation-avatar .user-avatar {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00a884, #25d366);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.85rem;
            color: white;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 168, 132, 0.5);
            border: 3px solid #1e2d34;
            animation: pulse 2s infinite;
            position: relative;
            z-index: 2;
        }

        .avatar-content {
            position: relative;
            z-index: 2;
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 168, 132, 0.5);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(0, 168, 132, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 168, 132, 0);
            }
        }

        .conversation-avatar .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .conversation-avatar .default-avatar-icon {
            font-size: 2.5rem;
            color: #a0a0a0;
        }

        .status-indicator {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 3px solid #0a161c;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }

        .status-indicator.online {
            background: linear-gradient(135deg, #34d399, #10b981);
        }

        .status-indicator.away {
            background: linear-gradient(135deg, #ffc107, #ff9800);
        }

        .conversation-info {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            height: 100%;
        }

        .conversation-header {
            display: flex;
            align-items: center;
            margin-bottom: 0.35rem;
            min-width: 0;
            width: 100%;
        }

        .conversation-name {
            font-weight: 600;
            font-size: 1.3rem;
            color: #e0e0e0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            min-width: 0;
            flex-shrink: 1;
            width: 100%;
        }

        .conversation-last-message {
            font-size: 1.05rem;
            color: #a0a0a0;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
            margin-top: 0.25rem;
            flex-shrink: 1;
            width: 100%;
        }

        .message-text {
            color: #c0c0c0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex-shrink: 1;
            width: 100%;
        }

        .no-message-text {
            color: #8696a0;
            font-style: italic;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex-shrink: 1;
            width: 100%;
        }

        .conversation-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.6rem;
            flex-shrink: 0;
            margin-left: 0.75rem;
            min-width: 0;
            height: 100%;
            justify-content: center;
        }

        .conversation-time {
            font-size: 0.95rem;
            color: #a0a0a0;
            white-space: nowrap;
        }

        .unread-count {
            background: linear-gradient(135deg, #00a884, #008f73);
            color: white;
            font-size: 0.9rem;
            font-weight: bold;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 168, 132, 0.5);
            animation: unreadPulse 2s infinite;
            flex-shrink: 0;
        }

        @keyframes unreadPulse {
            0% {
                box-shadow: 0 4px 12px rgba(0, 168, 132, 0.5);
            }
            50% {
                box-shadow: 0 4px 15px rgba(0, 168, 132, 0.7);
            }
            100% {
                box-shadow: 0 4px 12px rgba(0, 168, 132, 0.5);
            }
        }

        .no-conversations {
            text-align: center;
            padding: 5rem 2rem;
            color: #a0a0a0;
            animation: emptyStateAppear 0.5s ease-out;
        }

        @keyframes emptyStateAppear {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .no-conversations i {
            font-size: 5rem;
            margin-bottom: 1.75rem;
            color: #555;
            opacity: 0.8;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        .no-conversations p {
            font-size: 1.35rem;
            margin-bottom: 1.25rem;
            color: #c0c0c0;
        }

        /* Custom Scrollbar for Webkit browsers */
        .conversation-list::-webkit-scrollbar {
            width: 12px;
        }

        .conversation-list::-webkit-scrollbar-track {
            background: #0a161c;
            border-radius: 6px;
        }

        .conversation-list::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #2a3942, #00a884);
            border-radius: 6px;
            border: 2px solid #0a161c;
        }

        .conversation-list::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #8696a0, #00a884);
        }

        /* Ripple effect for click animation */
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(0, 168, 132, 0.3);
            transform: scale(0);
            animation: ripple 0.6s linear;
            z-index: 1;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .messages-page-container {
                height: calc(100vh - 2rem);
                margin: 0;
                border-radius: 0;
            }

            .sidebar-header {
                padding: 1.25rem 1.5rem;
            }

            .conversation-item {
                padding: 1.15rem 1.5rem;
                gap: 1.25rem;
            }

            .conversation-avatar .user-avatar {
                width: 55px;
                height: 55px;
                font-size: 1.6rem;
            }

            .conversation-name {
                font-size: 1.15rem;
            }

            .admin-badge {
                font-size: 0.75rem;
                padding: 0.2rem 0.5rem;
                margin-left: 0.65rem;
            }
        }

        /* Enhanced responsive design */
        @media (max-width: 1200px) {
            .messages-page-container {
                height: calc(100vh - 1.5rem);
                margin: 0.75rem;
                border-radius: 10px;
            }

            .sidebar-header {
                padding: 1.25rem 1.75rem;
            }

            .sidebar-header .title {
                font-size: 1.7rem;
            }

            .sidebar-header .action-icons .icon-button {
                width: 48px;
                height: 48px;
                font-size: 1.5rem;
            }

            .search-box {
                padding: 1rem 1.75rem;
            }

            .search-input {
                padding: 0.85rem 1.15rem 0.85rem 3.25rem;
                font-size: 1rem;
            }

            .search-icon {
                left: 1.25rem;
                font-size: 1.25rem;
            }

            .conversation-item {
                padding: 1.1rem 1.75rem;
                min-height: 85px;
                margin: 0 0.6rem;
            }

            .conversation-avatar .user-avatar {
                width: 58px;
                height: 58px;
                font-size: 1.65rem;
            }

            .conversation-name {
                font-size: 1.15rem;
            }

            .conversation-last-message {
                font-size: 0.95rem;
            }

            .conversation-time {
                font-size: 0.85rem;
            }

            .unread-count {
                width: 24px;
                height: 24px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 992px) {
            .messages-page-container {
                height: calc(100vh - 1rem);
                margin: 0.5rem;
                border-radius: 8px;
            }

            .sidebar-header {
                padding: 1.15rem 1.5rem;
            }

            .sidebar-header .title {
                font-size: 1.6rem;
            }

            .sidebar-header .action-icons .icon-button {
                width: 44px;
                height: 44px;
                font-size: 1.4rem;
            }

            .search-box {
                padding: 0.9rem 1.5rem;
            }

            .search-input {
                padding: 0.8rem 1rem 0.8rem 3rem;
                font-size: 0.95rem;
            }

            .search-icon {
                left: 1.15rem;
                font-size: 1.15rem;
            }

            .conversation-item {
                padding: 1rem 1.5rem;
                min-height: 80px;
                margin: 0 0.55rem;
            }

            .conversation-avatar .user-avatar {
                width: 55px;
                height: 55px;
                font-size: 1.55rem;
            }

            .conversation-name {
                font-size: 1.1rem;
            }

            .conversation-last-message {
                font-size: 0.9rem;
            }

            .conversation-time {
                font-size: 0.8rem;
            }

            .unread-count {
                width: 22px;
                height: 22px;
                font-size: 0.75rem;
            }
        }

        @media (max-width: 576px) {
            .messages-page-container {
                height: 100vh;
                margin: 0;
                border-radius: 0;
            }

            .sidebar-header {
                padding: 1rem 1.25rem;
            }

            .sidebar-header .title {
                font-size: 1.5rem;
            }

            .sidebar-header .action-icons .icon-button {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }

            .search-box {
                padding: 0.85rem 1.25rem;
            }

            .search-input {
                padding: 0.75rem 0.95rem 0.75rem 2.75rem;
                font-size: 0.9rem;
            }

            .search-icon {
                left: 1rem;
                font-size: 1.1rem;
            }

            .conversation-item {
                padding: 0.9rem 1.25rem;
                min-height: 70px;
                margin: 0 0.5rem;
                gap: 1rem;
            }

            .conversation-avatar .user-avatar {
                width: 50px;
                height: 50px;
                font-size: 1.4rem;
            }

            .conversation-name {
                font-size: 1rem;
            }

            .conversation-last-message {
                font-size: 0.85rem;
            }

            .conversation-time {
                font-size: 0.75rem;
            }

            .unread-count {
                width: 20px;
                height: 20px;
                font-size: 0.7rem;
            }

            .no-conversations {
                padding: 3rem 1.25rem;
            }

            .no-conversations i {
                font-size: 4rem;
                margin-bottom: 1.25rem;
            }

            .no-conversations p {
                font-size: 1.15rem;
                margin-bottom: 0.85rem;
            }
        }

        @media (max-width: 400px) {
            .sidebar-header {
                padding: 0.9rem 1rem;
            }

            .sidebar-header .title {
                font-size: 1.4rem;
            }

            .sidebar-header .action-icons .icon-button {
                width: 36px;
                height: 36px;
                font-size: 1.15rem;
            }

            .search-box {
                padding: 0.75rem 1rem;
            }

            .search-input {
                padding: 0.65rem 0.85rem 0.65rem 2.5rem;
                font-size: 0.85rem;
            }

            .search-icon {
                left: 0.85rem;
                font-size: 1rem;
            }

            .conversation-item {
                padding: 0.75rem 1rem;
                min-height: 65px;
                margin: 0 0.4rem;
                gap: 0.85rem;
            }

            .conversation-avatar .user-avatar {
                width: 45px;
                height: 45px;
                font-size: 1.25rem;
            }

            .conversation-name {
                font-size: 0.95rem;
            }

            .conversation-last-message {
                font-size: 0.8rem;
            }
        }

        /* Additional responsive fixes */
        @media (max-height: 600px) {
            .conversation-item {
                min-height: 60px;
                padding: 0.75rem 1.25rem;
            }

            .conversation-avatar .user-avatar {
                width: 45px;
                height: 45px;
                font-size: 1.25rem;
            }
        }

        /* Touch device optimizations */
        @media (hover: none) and (pointer: coarse) {
            .conversation-item:hover {
                transform: none;
                box-shadow: none;
            }

            .conversation-item:active {
                transform: translateX(5px);
                box-shadow: 3px 0 15px rgba(0, 0, 0, 0.2);
            }

            .sidebar-header .action-icons .icon-button:hover {
                transform: none;
            }

            .sidebar-header .action-icons .icon-button:active {
                transform: translateY(-2px) scale(1.02);
            }
        }

        /* Ensure proper spacing between conversations and send message section */
        .conversation-spacing {
            height: 1.5rem;
            flex-shrink: 0;
        }

        /* Online status indicator */
        .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #00a884;
            margin-right: 0.6rem;
            box-shadow: 0 0 6px rgba(0, 168, 132, 0.7);
        }

        /* Forwarded message indicator */
        .forwarded-indicator {
            font-size: 0.9rem;
            color: #8696a0;
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* Message Styles */
        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            background: #0a161c;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%231e3a4c' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            scroll-behavior: smooth;
            gap: 0;
            align-items: stretch;
        }

        .message {
            max-width: 75%;
            padding: 0.75rem 1.25rem;
            margin-bottom: 0.75rem;
            border-radius: 18px;
            position: relative;
            word-wrap: break-word;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            line-height: 1.4;
            animation: messageAppear 0.3s ease-out;
            clear: both;
            overflow: hidden;
            flex-shrink: 0;
            align-self: flex-start;
            width: fit-content;
            min-width: 100px;
        }

        .message.sent {
            align-self: flex-end;
            background: linear-gradient(135deg, #005c4b, #004d3e);
            color: #e9edef;
            border-bottom-right-radius: 5px;
            margin-left: auto;
        }

        .message.received {
            align-self: flex-start;
            background: linear-gradient(135deg, #2a3942, #222f35);
            color: #e9edef;
            border-bottom-left-radius: 5px;
            margin-right: auto;
        }

        /* Fix for message display to prevent overlapping */
        .message.sent,
        .message.received {
            position: relative;
            display: block;
            clear: both;
            float: none;
            align-self: flex-start;
        }

        /* Ensure proper message container behavior */
        .messages-container {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        /* Fix for conversation items to prevent text overlapping */
        .conversation-item {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
        }

        .conversation-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
        }

        .conversation-header {
            display: flex;
            align-items: center;
            width: 100%;
            min-width: 0;
        }

        .conversation-name {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-last-message {
            width: 100%;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            flex-shrink: 0;
            margin-left: 0.75rem;
        }

        .message-content {
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
            word-break: break-word;
            white-space: pre-wrap;
        }

        .message-time {
            font-size: 0.75rem;
            opacity: 0.8;
            margin-top: 0.25rem;
            text-align: right;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.25rem;
            flex-wrap: nowrap;
        }

        .message-status {
            display: inline-block;
            font-size: 0.75rem;
        }

        .message-status.sent { color: rgba(233, 237, 239, 0.6); }
        .message-status.delivered { color: rgba(233, 237, 239, 0.8); }
        .message-status.read { color: #53bdeb; }

        /* Add this to prevent text overlapping */
        .conversation-item,
        .message,
        .conversation-info,
        .conversation-header,
        .conversation-name,
        .conversation-status,
        .conversation-last-message,
        .message-content,
        .message-time {
            position: relative;
            z-index: 1;
        }

        /* Ensure proper text wrapping and overflow handling */
        .conversation-name,
        .conversation-status,
        .conversation-last-message,
        .message-content,
        .reply-preview-content {
            word-break: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
        }

        /* Fix for long text in message bubbles */
        .message-content {
            max-width: 100%;
            overflow: hidden;
        }

        /* Fix for conversation list items */
        .conversation-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        /* Ensure proper stacking context */
        .chat-container,
        .messages-page-container {
            isolation: isolate;
            contain: layout style;
        }

        .conversation-list,
        .messages-container {
            contain: layout style;
        }

        /* Ensure proper text rendering */
        body,
        .chat-container,
        .messages-page-container {
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Fix for all text elements to prevent overlapping */
        .conversation-name,
        .conversation-status,
        .conversation-last-message,
        .message-content,
        .reply-preview-content,
        .forwarded-indicator,
        .edited-indicator,
        .message-time,
        .conversation-time,
        .status-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.4;
        }

        /* Fix for message content specifically */
        .message-content {
            white-space: pre-wrap;
            word-break: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
            max-width: 100%;
        }

        /* Fix for conversation items */
        .conversation-item {
            contain: layout style;
        }

        /* Fix for messages */
        .message {
            contain: layout style;
        }

        /* Ensure proper stacking context */
        .message.sent,
        .message.received {
            position: relative;
            z-index: 1;
        }

        /* Fix for input areas */
        .message-input,
        .search-input {
            line-height: 1.4;
            text-align: left;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        /* Universal text handling fixes */
        * {
            box-sizing: border-box;
        }

        /* Ensure proper line height and text alignment */
        .conversation-name,
        .conversation-status,
        .conversation-last-message,
        .message-content,
        .reply-preview-content,
        .forwarded-indicator,
        .edited-indicator {
            line-height: 1.4;
            text-align: left;
        }

        /* Fix for message options to prevent overlap */
        .message-options {
            position: absolute;
            top: -0.6rem;
            right: 0.85rem;
            background: linear-gradient(135deg, #2a3942, #222f35);
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.4);
            display: none;
            z-index: 100;
            border: 1px solid #00a884;
            backdrop-filter: blur(10px);
            transform-origin: top right;
            animation: messageOptionsAppear 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        /* Fix for context menu */
        .context-menu {
            position: absolute;
            background: linear-gradient(135deg, #2a3942, #222f35);
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            border: 1px solid #00a884;
            overflow: hidden;
            backdrop-filter: blur(10px);
            transform-origin: top right;
            animation: contextMenuAppear 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        /* Fix for input areas */
        .message-input,
        .search-input {
            line-height: 1.4;
            text-align: left;
        }

        /* Ensure proper overflow handling for all text elements */
        .conversation-name,
        .conversation-status,
        .conversation-last-message,
        .message-content,
        .reply-preview-content,
        .forwarded-indicator,
        .edited-indicator,
        .message-time,
        .conversation-time,
        .status-text {
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Modern enhancements for WhatsApp/Messenger-like experience */
        .admin-badge {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
            font-size: 0.75rem;
            padding: 0.3rem 0.65rem;
            border-radius: 14px;
            font-weight: 700;
            margin-left: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 3px 8px rgba(255, 107, 107, 0.4);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 26px;
            flex-shrink: 0;
        }

        /* Enhanced message appearance */
        .message {
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            max-width: 80%;
            padding: 0.85rem 1.25rem;
            margin-bottom: 0.85rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: messageAppear 0.3s ease-out;
        }

        @keyframes messageAppear {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.sent {
            background: linear-gradient(135deg, #005c4b, #004d3e);
            border-bottom-right-radius: 6px;
            box-shadow: 0 4px 15px rgba(0, 92, 75, 0.4);
        }

        .message.received {
            background: linear-gradient(135deg, #2a3942, #222f35);
            border-bottom-left-radius: 6px;
            box-shadow: 0 4px 15px rgba(42, 57, 66, 0.4);
        }

        /* Enhanced typing indicator */
        .typing-indicator {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.25rem;
            background: linear-gradient(135deg, #202c33, #1a2429);
            border-radius: 20px;
            margin-bottom: 1rem;
            align-self: flex-start;
            font-size: 0.9rem;
            color: #8696a0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            max-width: 120px;
        }

        .typing-dots {
            display: flex;
            margin-left: 0.75rem;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: #00a884;
            border-radius: 50%;
            margin: 0 3px;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }

        /* Enhanced message options */
        .message-options {
            position: absolute;
            top: -0.5rem;
            right: 0.75rem;
            background: linear-gradient(135deg, #2a3942, #222f35);
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
            display: none;
            z-index: 100;
            border: 1px solid #00a884;
            backdrop-filter: blur(5px);
        }

        .message-option {
            padding: 0.6rem;
            color: #e9edef;
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.2s ease;
            border-radius: 8px;
        }

        .message-option:hover {
            background: linear-gradient(135deg, #00a884, #008f73);
            color: white;
        }

        /* Enhanced context menu */
        .context-menu {
            position: absolute;
            background: linear-gradient(135deg, #2a3942, #222f35);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            border: 1px solid #00a884;
            overflow: hidden;
            backdrop-filter: blur(5px);
        }

        .context-menu-item {
            padding: 0.9rem 1.5rem;
            cursor: pointer;
            font-size: 0.95rem;
            color: #e9edef;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }

        .context-menu-item:hover {
            background: linear-gradient(90deg, #00a884, #008f73);
            color: white;
        }

        /* Enhanced search box */
        .search-input-wrapper {
            position: relative;
            border-radius: 24px;
            background: linear-gradient(135deg, #202c33, #1a2429);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .search-input {
            padding: 0.9rem 1.25rem 0.9rem 3.25rem;
            border-radius: 24px;
            font-size: 1rem;
        }

        .search-icon {
            left: 1.25rem;
            font-size: 1.25rem;
        }

        /* Enhanced header */
        .sidebar-header {
            padding: 1.25rem 1.75rem;
        }

        .sidebar-header .title {
            font-size: 1.7rem;
        }

        .sidebar-header .action-icons .icon-button {
            width: 48px;
            height: 48px;
            font-size: 1.5rem;
        }

        /* Enhanced conversation items */
        .conversation-item {
            padding: 1.15rem 1.75rem;
            min-height: 85px;
            margin: 0 0.65rem;
            border-radius: 10px;
        }

        .conversation-avatar .user-avatar {
            width: 58px;
            height: 58px;
            font-size: 1.7rem;
        }

        .conversation-name {
            font-size: 1.15rem;
        }

        .conversation-last-message {
            font-size: 0.95rem;
        }

        .conversation-time {
            font-size: 0.85rem;
        }

        .unread-count {
            width: 24px;
            height: 24px;
            font-size: 0.8rem;
        }

        /* Enhanced empty state */
        .no-conversations {
            padding: 4rem 1.5rem;
        }

        .no-conversations i {
            font-size: 4.5rem;
            margin-bottom: 1.5rem;
        }

        .no-conversations p {
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }

        /* Enhanced scrollbar */
        .conversation-list::-webkit-scrollbar {
            width: 8px;
        }

        .conversation-list::-webkit-scrollbar-thumb {
            border-radius: 4px;
            border: 1px solid #0a161c;
        }

        /* Enhanced animations */
        @keyframes messageOptionsAppear {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes contextMenuAppear {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Additional fixes for text overlapping */
        .message {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            width: fit-content;
            max-width: 75%;
        }

        .message.sent {
            align-self: flex-end;
            margin-left: auto;
        }

        .message.received {
            align-self: flex-start;
            margin-right: auto;
        }

        .message-content {
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
            line-height: 1.5;
        }

        .message-time {
            align-self: flex-end;
            margin-top: 0.25rem;
        }

        .conversation-item {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
            width: 100%;
        }

        .conversation-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
        }

        .conversation-header {
            display: flex;
            align-items: center;
            width: 100%;
            min-width: 0;
        }

        .conversation-name {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-last-message {
            width: 100%;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            flex-shrink: 0;
            margin-left: 0.75rem;
        }

        /* Enhanced ripple effect */
        @keyframes ripple {
            to {
                transform: scale(3);
                opacity: 0;
            }
        }

        /* Enhanced glow effects */
        @keyframes glowPulse {
            0% {
                box-shadow: inset 0 0 3px rgba(0, 168, 132, 0.2);
            }
            50% {
                box-shadow: inset 0 0 10px rgba(0, 168, 132, 0.4);
            }
            100% {
                box-shadow: inset 0 0 3px rgba(0, 168, 132, 0.2);
            }
        }

        /* Enhanced pulse animation */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 168, 132, 0.4);
            }
            70% {
                box-shadow: 0 0 0 12px rgba(0, 168, 132, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 168, 132, 0);
            }
        }

        /* Enhanced unread pulse */
        @keyframes unreadPulse {
            0% {
                box-shadow: 0 4px 10px rgba(0, 168, 132, 0.5);
            }
            50% {
                box-shadow: 0 4px 12px rgba(0, 168, 132, 0.7);
            }
            100% {
                box-shadow: 0 4px 10px rgba(0, 168, 132, 0.5);
            }
        }

        /* Enhanced animations and visual effects */
        @keyframes messageAppear {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes headerAppear {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes containerAppear {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes itemAppear {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes listAppear {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Enhanced visual effects */
        .message {
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: messageAppear 0.3s ease-out;
        }

        .message.sent {
            background: linear-gradient(135deg, #005c4b, #004d3e);
            border-bottom-right-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 92, 75, 0.4);
        }

        .message.received {
            background: linear-gradient(135deg, #2a3942, #222f35);
            border-bottom-left-radius: 8px;
            box-shadow: 0 4px 15px rgba(42, 57, 66, 0.4);
        }

        .conversation-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: itemAppear 0.3s ease-out;
            animation-fill-mode: both;
        }

        .conversation-item:hover {
            transform: translateX(10px);
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.3);
        }

        .conversation-item.highlighted {
            animation: glowPulse 2s infinite;
        }

        .user-avatar {
            animation: pulse 2s infinite;
        }

        .unread-count {
            animation: unreadPulse 2s infinite;
        }

        .sidebar-header .action-icons .icon-button {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-header .action-icons .icon-button:hover {
            transform: translateY(-3px) scale(1.05);
        }

        .sidebar-header .action-icons .icon-button:active {
            transform: translateY(-1px) scale(1.02);
        }

        .search-input {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .search-input:focus {
            transform: translateY(-2px);
        }
    </style>
    @endpush

    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white p-0">
        <div class="messages-page-container">
            <!-- Header -->
            <div class="sidebar-header">
                <h2 class="title">Chats</h2>
                <div class="action-icons">
                    <button class="icon-button" title="New Chat">
                        <i class="bx bx-plus"></i>
                    </button>
                    <button class="icon-button" title="Menu">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                </div>
            </div>

            <!-- Search Box -->
            <div class="search-box">
                <div class="search-input-wrapper">
                    <i class="bx bx-search search-icon"></i>
                    <input
                        type="text"
                        class="search-input"
                        placeholder="Search or start a new chat"
                        id="conversation-search"
                    >
                </div>
            </div>

            <!-- Conversation List -->
            <div class="conversation-list" id="conversation-list">
                @forelse($users as $user)
                    @if($user->id !== auth()->id())
                        @php
                            $lastMessage = \App\Models\Message::where(function($query) use ($user) {
                                $query->where('from_user_id', auth()->id())
                                      ->where('to_user_id', $user->id);
                            })->orWhere(function($query) use ($user) {
                                $query->where('from_user_id', $user->id)
                                      ->where('to_user_id', auth()->id());
                            })->latest()->first();

                            $unreadCount = \App\Models\Message::where('from_user_id', $user->id)
                                ->where('to_user_id', auth()->id())
                                ->whereNull('read_at')
                                ->count();
                        @endphp

                        <div class="conversation-item {{ $unreadCount > 0 ? 'highlighted' : '' }}"
                             onclick="window.location='{{ route('chat.conversation', $user->id) }}'">
                            <div class="conversation-avatar">
                                <div class="user-avatar">
                                    <div class="avatar-content">{{ substr($user->name, 0, 1) }}</div>
                                </div>
                                <span class="status-indicator online"></span>
                            </div>
                            <div class="conversation-info">
                                <div class="conversation-header">
                                    <div class="conversation-name">
                                        {{ $user->name }}
                                        @if($user->hasRole('super_admin'))
                                            <span class="admin-badge">ADMIN</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="conversation-last-message">
                                    @if($lastMessage)
                                        @if($lastMessage->from_user_id === auth()->id())
                                            <i class="message-status-icon {{ $lastMessage->status === 'read' ? 'read' : '' }} bx bx-check{{ $lastMessage->status === 'read' ? '-double' : '' }}"></i>
                                        @endif
                                        <span class="message-text">{{ Str::limit($lastMessage->body, 30) }}</span>
                                    @else
                                        <span class="no-message-text">No messages yet</span>
                                    @endif
                                </div>
                            </div>
                            <div class="conversation-meta">
                                @if($lastMessage)
                                    <span class="conversation-time">
                                        @if($lastMessage->created_at->isToday())
                                            {{ $lastMessage->created_at->format('H:i') }}
                                        @elseif($lastMessage->created_at->isYesterday())
                                            Yesterday
                                        @else
                                            {{ $lastMessage->created_at->format('M d') }}
                                        @endif
                                    </span>
                                @endif
                                @if($unreadCount > 0)
                                    <span class="unread-count">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                                @endif
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="no-conversations">
                        <i class="bx bxs-chat"></i>
                        <p>No conversations yet.</p>
                        <p style="font-size: 1rem; color: #888; margin-top: 0.5rem;">Start a conversation by messaging someone</p>
                    </div>
                @endforelse

                <!-- Add spacing between conversations and send message section -->
                <div class="conversation-spacing"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Real-time search for conversations
        document.getElementById('conversation-search').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const conversationItems = document.querySelectorAll('.conversation-item');

            conversationItems.forEach(item => {
                const userName = item.querySelector('.conversation-name').textContent.toLowerCase();
                if (userName.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Keyboard shortcut for search (Ctrl+K)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'k') {
                e.preventDefault();
                document.getElementById('conversation-search').focus();
            }
            if (e.key === 'Escape') {
                document.getElementById('conversation-search').value = '';
                document.getElementById('conversation-search').blur();
                document.querySelectorAll('.conversation-item').forEach(item => {
                    item.style.display = 'flex';
                });
            }
        });

        // Add click animation to conversation items
        document.querySelectorAll('.conversation-item').forEach(item => {
            item.addEventListener('click', function(e) {
                // Add ripple effect
                const ripple = document.createElement('div');
                ripple.className = 'ripple';

                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = size + 'px';
                ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size/2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size/2) + 'px';

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    </script>
    @endpush
</x-layouts.app>
