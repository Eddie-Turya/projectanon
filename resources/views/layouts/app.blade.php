<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProjectAnon - Premium Project Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        premium: {
                            gold: '#FFD700',
                            'gold-dark': '#B8860B',
                            navy: '#0F172A',
                            'navy-light': '#1E293B',
                            light: '#FAFBFC',
                            dark: '#020617',
                            accent: '#8B5CF6',
                            'accent-light': '#A78BFA'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'slide-in-right': 'slideInRight 0.6s ease-out',
                        'pulse-glow': 'pulseGlow 2s infinite',
                        'bounce-subtle': 'bounceSubtle 2s infinite',
                        'float': 'float 4s ease-in-out infinite',
                        'shimmer': 'shimmer 2s linear infinite',
                        'gradient-shift': 'gradientShift 3s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideInRight: {
                            '0%': { transform: 'translateX(30px)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        pulseGlow: {
                            '0%, 100%': { boxShadow: '0 0 20px rgba(255, 215, 0, 0.3)' },
                            '50%': { boxShadow: '0 0 40px rgba(255, 215, 0, 0.6)' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        },
                        gradientShift: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        },
                        bounceSubtle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' },
                        }
                    },
                    backgroundSize: {
                        '300%': '300% 300%'
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800&display=swap');
        
        :root {
            --sidebar-width: 300px;
            --sidebar-collapsed-width: 85px;
            --header-height: 90px;
            --transition-speed: 0.4s;
            --border-radius: 20px;
            --shadow-light: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-dark: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
        }
        
        * {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            overflow-x: hidden;
            background: linear-gradient(135deg, #FAFBFC 0%, #F1F5F9 100%);
        }
        
        .dark body {
            background: linear-gradient(135deg, #020617 0%, #0F172A 100%);
        }
        
        .premium-font {
            font-family: 'Playfair Display', serif;
        }
        
        /* Enhanced Premium Gradients */
        .premium-gradient {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
            background-size: 300% 300%;
            animation: gradientShift 8s ease-in-out infinite;
        }
        
        .gold-gradient {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 50%, #FF8C00 100%);
            background-size: 300% 300%;
            animation: gradientShift 6s ease-in-out infinite;
        }
        
        .premium-gradient-text {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 50%, #FF8C00 100%);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 4s ease-in-out infinite;
        }
        
        /* Glassmorphism Cards */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .dark .glass-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-dark);
        }
        
        .glass-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 32px 64px -12px rgba(0, 0, 0, 0.15);
        }
        
        .dark .glass-card:hover {
            box-shadow: 0 32px 64px -12px rgba(0, 0, 0, 0.6);
        }
        
        /* Enhanced Premium Cards */
        .premium-card {
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
        }
        
        .premium-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #FFD700, #FFA500, #FF8C00);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .premium-card:hover::before {
            opacity: 1;
        }
        
        .dark .premium-card {
            box-shadow: var(--shadow-dark);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .premium-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        /* Enhanced Stat Cards */
        .stat-card {
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: var(--border-radius);
            overflow: hidden;
            position: relative;
            backdrop-filter: blur(20px);
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.8s ease;
        }
        
        .stat-card:hover::after {
            left: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
        }
        
        /* Premium Toggle Switch */
        .premium-toggle {
            position: relative;
            width: 60px;
            height: 30px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }
        
        .premium-toggle::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 8px rgba(255, 215, 0, 0.3);
        }
        
        .premium-toggle.active {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            border-color: #FFD700;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.4);
        }
        
        .premium-toggle.active::before {
            transform: translateX(30px);
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        /* Enhanced Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 1px;
            height: 100%;
            background: linear-gradient(180deg, transparent, #FFD700, transparent);
            opacity: 0.3;
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        
        .sidebar-header {
            padding: 30px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }
        
        .sidebar-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 50px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #FFD700, transparent);
            transform: translateX(-50%);
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 16px;
            color: #FFD700;
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 28px;
            white-space: nowrap;
            overflow: hidden;
            transition: all var(--transition-speed) ease;
        }
        
        .sidebar-logo i {
            font-size: 32px;
            filter: drop-shadow(0 0 10px rgba(255, 215, 0, 0.5));
        }
        
        .sidebar.collapsed .sidebar-logo span {
            opacity: 0;
            width: 0;
        }
        
        .premium-toggle-btn {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FFD700;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }
        
        .premium-toggle-btn:hover {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.2) 0%, rgba(255, 165, 0, 0.1) 100%);
            transform: scale(1.1);
            box-shadow: 0 8px 16px rgba(255, 215, 0, 0.2);
        }
        
        .sidebar.collapsed .premium-toggle-btn {
            transform: rotate(180deg);
        }
        
        .sidebar.collapsed .premium-toggle-btn:hover {
            transform: rotate(180deg) scale(1.1);
        }
        
        /* Enhanced Navigation */
        .nav-item {
            display: flex;
            align-items: center;
            padding: 18px 24px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            white-space: nowrap;
            margin: 4px 12px;
            border-radius: 16px;
        }
        
        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, #FFD700, #FFA500);
            border-radius: 16px;
            transition: width var(--transition-speed) ease;
            z-index: -1;
        }
        
        .nav-item:hover::before,
        .nav-item.active::before {
            width: 100%;
        }
        
        .nav-item:hover,
        .nav-item.active {
            color: white;
            transform: translateX(8px);
        }
        
        .nav-item i {
            min-width: 28px;
            font-size: 20px;
            margin-right: 16px;
            transition: all var(--transition-speed) ease;
        }
        
        .nav-item:hover i,
        .nav-item.active i {
            transform: scale(1.2);
            filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.5));
        }
        
        .sidebar.collapsed .nav-item span {
            opacity: 0;
            width: 0;
        }
        
        .sidebar.collapsed .nav-item {
            justify-content: center;
            margin: 4px 8px;
            padding: 18px 8px;
        }
        
        .sidebar.collapsed .nav-item i {
            margin-right: 0;
        }
        
        /* Enhanced Theme Toggle */
        .theme-toggle-wrapper {
            padding: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }
        
        .theme-toggle-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.02) 100%);
            padding: 16px 20px;
            border-radius: 16px;
            color: rgba(255, 255, 255, 0.8);
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .theme-toggle-container:hover {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.05) 100%);
            color: #FFD700;
            transform: scale(1.02);
        }
        
        .theme-toggle-text {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        
        .theme-toggle-text i {
            font-size: 18px;
        }
        
        .sidebar.collapsed .theme-toggle-text span {
            opacity: 0;
            width: 0;
        }
        
        /* Enhanced Buttons */
        .premium-btn {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            color: white;
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.3);
            border-radius: 14px;
            position: relative;
            overflow: hidden;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .premium-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }
        
        .premium-btn:hover::before {
            left: 100%;
        }
        
        .premium-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.4);
        }
        
        .gold-btn {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            color: #0F172A;
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
            border-radius: 14px;
            font-weight: 700;
        }
        
        .gold-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(255, 215, 0, 0.5);
            background: linear-gradient(135deg, #FFA500 0%, #FFD700 100%);
        }
        
        /* Enhanced Form Elements */
        .premium-input,
        .premium-select {
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 14px 18px;
            transition: all var(--transition-speed) ease;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            font-weight: 500;
        }
        
        .dark .premium-input,
        .dark .premium-select {
            border: 2px solid rgba(255, 255, 255, 0.1);
            background: rgba(15, 23, 42, 0.5);
            color: white;
        }
        
        .premium-input:focus,
        .premium-select:focus {
            outline: none;
            border-color: #FFD700;
            box-shadow: 0 0 0 4px rgba(255, 215, 0, 0.2);
            transform: scale(1.02);
        }
        
        /* Status Badges Enhanced */
        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
            color: #92400E;
            border: 1px solid #F59E0B;
        }
        
        .status-pending::before {
            background: #F59E0B;
            animation: pulseGlow 2s infinite;
        }
        
        .dark .status-pending {
            background: linear-gradient(135deg, #78350F 0%, #92400E 100%);
            color: #FCD34D;
        }
        
        .status-in-progress {
            background: linear-gradient(135deg, #DBEAFE 0%, #BFDBFE 100%);
            color: #1E40AF;
            border: 1px solid #3B82F6;
        }
        
        .status-in-progress::before {
            background: #3B82F6;
            animation: bounceSubtle 1s infinite;
        }
        
        .dark .status-in-progress {
            background: linear-gradient(135deg, #1E3A8A 0%, #1E40AF 100%);
            color: #93C5FD;
        }
        
        .status-completed {
            background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%);
            color: #065F46;
            border: 1px solid #10B981;
        }
        
        .status-completed::before {
            background: #10B981;
        }
        
        .dark .status-completed {
            background: linear-gradient(135deg, #064E3B 0%, #065F46 100%);
            color: #6EE7B7;
        }
        
        /* Enhanced Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(30px) scale(0.9); opacity: 0; }
            to { transform: translateX(0) scale(1); opacity: 1; }
        }
        
        /* Custom Scrollbar Enhanced */
        ::-webkit-scrollbar {
            width: 12px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border-radius: 10px;
            border: 2px solid transparent;
            background-clip: content-box;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #FFA500, #FFD700);
            background-clip: content-box;
        }
        
        /* Notification Badge Enhanced */
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: white;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.6);
            animation: bounceSubtle 2s infinite;
            border: 2px solid white;
        }
        
        .dark .notification-badge {
            border-color: #0F172A;
        }
        
        /* Main Content Enhanced */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            padding: 24px;
        }
        
        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        /* Mobile Responsiveness Enhanced */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 16px;
            }
            
            .main-content.expanded {
                margin-left: 0;
            }
            
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.6);
                z-index: 999;
                backdrop-filter: blur(8px);
                transition: all 0.3s ease;
            }
            
            .overlay.active {
                display: block;
            }
        }
        
        /* Decorative Elements Enhanced */
        .decorative-corner {
            position: absolute;
            width: 150px;
            height: 150px;
            top: 0;
            right: 0;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 165, 0, 0.05));
            border-top-right-radius: var(--border-radius);
            border-bottom-left-radius: 50px;
            opacity: 0.6;
        }
        
        .decorative-corner::after {
            content: '';
            position: absolute;
            top: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            border: 3px solid #FFD700;
            border-radius: 50%;
            opacity: 0.3;
        }
    </style>
</head>
<body class="bg-premium-light dark:bg-premium-dark text-gray-800 dark:text-gray-200">
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-crown animate-float"></i>
                <span>ProjectAnon</span>
            </div>
            <button class="premium-toggle-btn" id="sidebar-toggle">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>
        
        <div class="sidebar-nav" style="padding: 20px 0;">
            <a href="#" class="nav-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-tasks"></i>
                <span>Projects</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Calendar</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-chart-line"></i>
                <span>Analytics</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Team</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>
        
        <div class="theme-toggle-wrapper">
            <div class="theme-toggle-container" id="theme-toggle">
                <div class="theme-toggle-text">
                    <i class="fas fa-moon"></i>
                    <span>Dark Mode</span>
                </div>
                <div class="premium-toggle" id="theme-toggle-switch"></div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content" id="main-content">
        <!-- Header -->
        <header class="premium-card p-8 mb-8 flex justify-between items-center relative overflow-hidden animate-fade-in">
            <div class="decorative-corner"></div>
            <div class="flex items-center">
                <button class="md:hidden text-gray-500 dark:text-gray-400 hover:text-premium-gold transition-all duration-300 mr-4 p-2 rounded-lg hover:bg-white/10" id="mobile-menu-button">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <div>
                    <h1 class="text-4xl font-bold premium-font">Welcome, <span class="premium-gradient-text">John Doe</span></h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-3 text-lg">Manage your projects and update their status with premium elegance</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <div class="relative">
                    <button class="text-gray-500 dark:text-gray-400 hover:text-premium-gold transition-all duration-300 relative p-3 rounded-full hover:bg-white/10" id="notification-button">
                        <i class="fas fa-bell text-2xl"></i>
                        <span class="notification-badge">5</span>
                    </button>
                </div>
                
                <div class="relative">
                    <button class="flex items-center space-x-4 group p-2 rounded-2xl hover:bg-white/10 transition-all duration-300" id="profile-button">
                        <div class="h-14 w-14 rounded-full bg-gradient-to-br from-premium-gold to-premium-gold-dark flex items-center justify-center text-premium-navy font-bold shadow-lg group-hover:scale-105 transition-transform text-lg">
                            JD
                        </div>
                        <div class="text-left hidden md:block">
                            <p class="font-semibold text-lg">John Doe</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Premium Admin</p>
                        </div>
                    </button>
                </div>
            </div>
        </header>
        
        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
            <div class="stat-card bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 text-white p-8 animate-slide-in-right relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 -mr-6 -mt-6 bg-white bg-opacity-10 rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-16 h-16 -ml-4 -mb-4 bg-white bg-opacity-5 rounded-full"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-blue-100 font-medium text-sm uppercase tracking-wider">Total Projects</p>
                        <p class="text-4xl font-bold mt-3 mb-2">24</p>
                        <div class="flex items-center mt-4">
                            <i class="fas fa-arrow-up text-green-300 mr-2"></i>
                            <span class="text-sm text-blue-100">+2 from last week</span>
                        </div>
                    </div>
                    <div class="bg-blue-400 bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-folder-open text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card bg-gradient-to-br from-green-500 via-green-600 to-green-700 text-white p-8 animate-slide-in-right relative overflow-hidden" style="animation-delay: 0.1s">
                <div class="absolute top-0 right-0 w-24 h-24 -mr-6 -mt-6 bg-white bg-opacity-10 rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-16 h-16 -ml-4 -mb-4 bg-white bg-opacity-5 rounded-full"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-green-100 font-medium text-sm uppercase tracking-wider">Completed</p>
                        <p class="text-4xl font-bold mt-3 mb-2">18</p>
                        <div class="flex items-center mt-4">
                            <i class="fas fa-arrow-up text-green-300 mr-2"></i>
                            <span class="text-sm text-green-100">+3 from last week</span>
                        </div>
                    </div>
                    <div class="bg-green-400 bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card bg-gradient-to-br from-amber-500 via-amber-600 to-amber-700 text-white p-8 animate-slide-in-right relative overflow-hidden" style="animation-delay: 0.2s">
                <div class="absolute top-0 right-0 w-24 h-24 -mr-6 -mt-6 bg-white bg-opacity-10 rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-16 h-16 -ml-4 -mb-4 bg-white bg-opacity-5 rounded-full"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-amber-100 font-medium text-sm uppercase tracking-wider">In Progress</p>
                        <p class="text-4xl font-bold mt-3 mb-2">4</p>
                        <div class="flex items-center mt-4">
                            <i class="fas fa-arrow-up text-green-300 mr-2"></i>
                            <span class="text-sm text-amber-100">+1 from last week</span>
                        </div>
                    </div>
                    <div class="bg-amber-400 bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-spinner fa-spin text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card bg-gradient-to-br from-red-500 via-red-600 to-red-700 text-white p-8 animate-slide-in-right relative overflow-hidden" style="animation-delay: 0.3s">
                <div class="absolute top-0 right-0 w-24 h-24 -mr-6 -mt-6 bg-white bg-opacity-10 rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-16 h-16 -ml-4 -mb-4 bg-white bg-opacity-5 rounded-full"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-red-100 font-medium text-sm uppercase tracking-wider">Pending</p>
                        <p class="text-4xl font-bold mt-3 mb-2">2</p>
                        <div class="flex items-center mt-4">
                            <i class="fas fa-arrow-down text-red-300 mr-2"></i>
                            <span class="text-sm text-red-100">-2 from last week</span>
                        </div>
                    </div>
                    <div class="bg-red-400 bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Status Filter -->
        <div class="premium-card p-8 mb-8 animate-fade-in" style="animation-delay: 0.4s">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold premium-font premium-gradient-text">Filter Projects</h2>
                <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                    <i class="fas fa-filter"></i>
                    <span>Advanced Filtering</span>
                </div>
            </div>
            <form class="flex flex-col md:flex-row gap-6 items-start md:items-end">
                <div class="flex-1">
                    <label class="block text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Status Filter</label>
                    <select name="status" class="premium-select w-full">
                        <option value="">All Statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Date Range</label>
                    <input type="date" class="premium-input w-full">
                </div>
                <div class="flex gap-4">
                    <button class="premium-btn px-8 py-4 font-semibold">Apply Filters</button>
                    <button type="button" class="text-gray-500 dark:text-gray-400 hover:text-premium-gold transition-colors px-6 py-4 rounded-lg hover:bg-white/5">Clear All</button>
                </div>
            </form>
        </div>
        
        <!-- Projects Section -->
        <div class="premium-card p-8 mb-8 animate-fade-in" style="animation-delay: 0.5s">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold premium-font premium-gradient-text mb-2">My Premium Projects</h2>
                    <p class="text-gray-500 dark:text-gray-400">Manage and track your project portfolio</p>
                </div>
                <button class="gold-btn px-6 py-3 flex items-center font-semibold transition-all hover:shadow-2xl" id="add-project-btn">
                    <i class="fas fa-plus mr-3"></i>
                    Add New Project
                </button>
            </div>
            
            <div class="glass-card p-2 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-premium-navy dark:to-premium-navy-light">
                                <th class="text-left py-6 px-8 font-bold text-gray-700 dark:text-premium-gold rounded-tl-2xl">Project Title</th>
                                <th class="text-left py-6 px-8 font-bold text-gray-700 dark:text-premium-gold">Description</th>
                                <th class="text-left py-6 px-8 font-bold text-gray-700 dark:text-premium-gold">Status</th>
                                <th class="text-left py-6 px-8 font-bold text-gray-700 dark:text-premium-gold">Progress</th>
                                <th class="text-left py-6 px-8 font-bold text-gray-700 dark:text-premium-gold rounded-tr-2xl">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/5 transition-all duration-300 group">
                                <td class="py-6 px-8">
                                    <div class="font-semibold text-lg group-hover:text-premium-gold transition-colors">E-commerce Platform</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Due: Aug 30, 2025</div>
                                </td>
                                <td class="py-6 px-8 text-gray-600 dark:text-gray-300">Modern responsive e-commerce solution with advanced features</td>
                                <td class="py-6 px-8">
                                    <span class="status-badge status-in-progress">In Progress</span>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full transition-all duration-300" style="width: 75%"></div>
                                    </div>
                                    <span class="text-sm text-gray-500 dark:text-gray-400 mt-2 block">75% Complete</span>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="flex gap-3">
                                        <button class="text-blue-500 hover:text-blue-700 border border-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/20 px-4 py-2 rounded-lg transition-all font-medium">
                                            <i class="fas fa-sync-alt mr-2"></i> Update
                                        </button>
                                        <button class="text-red-500 hover:text-red-700 border border-red-500 hover:bg-red-50 dark:hover:bg-red-500/20 px-4 py-2 rounded-lg transition-all font-medium">
                                            <i class="fas fa-trash mr-2"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/5 transition-all duration-300 group">
                                <td class="py-6 px-8">
                                    <div class="font-semibold text-lg group-hover:text-premium-gold transition-colors">Mobile App Design</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Due: Sep 15, 2025</div>
                                </td>
                                <td class="py-6 px-8 text-gray-600 dark:text-gray-300">iOS and Android app with premium UI/UX design</td>
                                <td class="py-6 px-8">
                                    <span class="status-badge status-completed">Completed</span>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                        <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full transition-all duration-300" style="width: 100%"></div>
                                    </div>
                                    <span class="text-sm text-gray-500 dark:text-gray-400 mt-2 block">100% Complete</span>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="flex gap-3">
                                        <button class="text-green-500 hover:text-green-700 border border-green-500 hover:bg-green-50 dark:hover:bg-green-500/20 px-4 py-2 rounded-lg transition-all font-medium">
                                            <i class="fas fa-eye mr-2"></i> View
                                        </button>
                                        <button class="text-red-500 hover:text-red-700 border border-red-500 hover:bg-red-50 dark:hover:bg-red-500/20 px-4 py-2 rounded-lg transition-all font-medium">
                                            <i class="fas fa-trash mr-2"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/5 transition-all duration-300 group">
                                <td class="py-6 px-8">
                                    <div class="font-semibold text-lg group-hover:text-premium-gold transition-colors">Data Analytics Dashboard</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Due: Oct 1, 2025</div>
                                </td>
                                <td class="py-6 px-8 text-gray-600 dark:text-gray-300">Real-time analytics with interactive charts and reports</td>
                                <td class="py-6 px-8">
                                    <span class="status-badge status-pending">Pending</span>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                        <div class="bg-gradient-to-r from-amber-500 to-amber-600 h-3 rounded-full transition-all duration-300" style="width: 25%"></div>
                                    </div>
                                    <span class="text-sm text-gray-500 dark:text-gray-400 mt-2 block">25% Complete</span>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="flex gap-3">
                                        <button class="text-blue-500 hover:text-blue-700 border border-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/20 px-4 py-2 rounded-lg transition-all font-medium">
                                            <i class="fas fa-sync-alt mr-2"></i> Update
                                        </button>
                                        <button class="text-red-500 hover:text-red-700 border border-red-500 hover:bg-red-50 dark:hover:bg-red-500/20 px-4 py-2 rounded-lg transition-all font-medium">
                                            <i class="fas fa-trash mr-2"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Add New Project Form -->
        <div class="premium-card p-8 mb-8 hidden animate-fade-in" id="project-form">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold premium-font premium-gradient-text mb-2">Create New Project</h2>
                    <p class="text-gray-500 dark:text-gray-400">Add a new project to your premium portfolio</p>
                </div>
                <button class="text-gray-500 dark:text-gray-400 hover:text-red-500 transition-colors p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-500/20" id="close-form">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Project Title</label>
                    <input type="text" name="title" placeholder="Enter project title" class="premium-input w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Status</label>
                    <select name="status" class="premium-select w-full" required>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Due Date</label>
                    <input type="date" name="due_date" class="premium-input w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Priority</label>
                    <select name="priority" class="premium-select w-full" required>
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Description</label>
                    <textarea name="description" placeholder="Enter project description" class="premium-input w-full" rows="4" required></textarea>
                </div>
                <div class="md:col-span-2 flex justify-end gap-4 pt-4">
                    <button type="button" id="cancel-project" class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white px-8 py-4 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-all font-semibold">
                        Cancel
                    </button>
                    <button type="submit" class="gold-btn px-8 py-4 font-semibold">
                        <i class="fas fa-plus mr-2"></i>
                        Create Project
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Enhanced Kanban Board -->
        <div class="premium-card p-8 animate-fade-in" style="animation-delay: 0.6s">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold premium-font premium-gradient-text mb-2">Premium Kanban Board</h2>
                    <p class="text-gray-500 dark:text-gray-400">Drag and drop projects to update their status</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Pending</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">In Progress</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Completed</span>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Pending Column -->
                <div class="glass-card p-6 rounded-2xl min-h-96">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-lg flex items-center">
                            <div class="w-4 h-4 rounded-full bg-amber-500 mr-3"></div>
                            Pending
                        </h3>
                        <span class="bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300 text-sm px-3 py-1 rounded-full font-semibold">1</span>
                    </div>
                    <div class="space-y-4">
                        <div class="glass-card p-6 cursor-move hover:scale-105 transition-all duration-300 border-l-4 border-amber-500" draggable="true">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold text-gray-800 dark:text-white">Data Analytics Dashboard</h4>
                                <div class="w-8 h-8 rounded-full bg-amber-100 dark:bg-amber-900 flex items-center justify-center">
                                    <i class="fas fa-exclamation text-amber-500 text-sm"></i>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Real-time analytics with interactive charts</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="far fa-clock mr-1"></i>
                                    <span>Due: Oct 1</span>
                                </div>
                                <div class="bg-amber-500 text-white text-xs px-2 py-1 rounded-full font-bold">HIGH</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- In Progress Column -->
                <div class="glass-card p-6 rounded-2xl min-h-96">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-lg flex items-center">
                            <div class="w-4 h-4 rounded-full bg-blue-500 mr-3"></div>
                            In Progress
                        </h3>
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 text-sm px-3 py-1 rounded-full font-semibold">1</span>
                    </div>
                    <div class="space-y-4">
                        <div class="glass-card p-6 cursor-move hover:scale-105 transition-all duration-300 border-l-4 border-blue-500" draggable="true">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold text-gray-800 dark:text-white">E-commerce Platform</h4>
                                <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                                    <i class="fas fa-spinner fa-spin text-blue-500 text-sm"></i>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Modern responsive e-commerce solution</p>
                            <div class="mb-4">
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full" style="width: 75%"></div>
                                </div>
                                <span class="text-xs text-gray-500 mt-1 block">75% Complete</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="far fa-clock mr-1"></i>
                                    <span>Due: Aug 30</span>
                                </div>
                                <div class="bg-orange-500 text-white text-xs px-2 py-1 rounded-full font-bold">MED</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Completed Column -->
                <div class="glass-card p-6 rounded-2xl min-h-96">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-lg flex items-center">
                            <div class="w-4 h-4 rounded-full bg-green-500 mr-3"></div>
                            Completed
                        </h3>
                        <span class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 text-sm px-3 py-1 rounded-full font-semibold">1</span>
                    </div>
                    <div class="space-y-4">
                        <div class="glass-card p-6 cursor-move hover:scale-105 transition-all duration-300 border-l-4 border-green-500" draggable="true">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold text-gray-800 dark:text-white">Mobile App Design</h4>
                                <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                    <i class="fas fa-check text-green-500 text-sm"></i>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">iOS and Android app with premium UI/UX</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="far fa-calendar-check mr-1"></i>
                                    <span>Completed Aug 15</span>
                                </div>
                                <div class="bg-green-500 text-white text-xs px-2 py-1 rounded-full font-bold">✓ DONE</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // State Management
        let sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        let isDarkMode = localStorage.getItem('darkMode') === 'true' || 
                        (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches);

        // DOM Elements
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const overlay = document.getElementById('overlay');
        const themeToggle = document.getElementById('theme-toggle');
        const themeToggleSwitch = document.getElementById('theme-toggle-switch');
        const addProjectBtn = document.getElementById('add-project-btn');
        const projectForm = document.getElementById('project-form');
        const cancelProjectBtn = document.getElementById('cancel-project');
        const closeFormBtn = document.getElementById('close-form');

        // Initialize Theme
        function initializeTheme() {
            if (isDarkMode) {
                document.documentElement.classList.add('dark');
                themeToggleSwitch.classList.add('active');
            } else {
                document.documentElement.classList.remove('dark');
                themeToggleSwitch.classList.remove('active');
            }
        }

        // Initialize Sidebar
        function initializeSidebar() {
            if (sidebarCollapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            }
        }

        // Theme Toggle
        function toggleTheme() {
            isDarkMode = !isDarkMode;
            localStorage.setItem('darkMode', isDarkMode);
            
            if (isDarkMode) {
                document.documentElement.classList.add('dark');
                themeToggleSwitch.classList.add('active');
            } else {
                document.documentElement.classList.remove('dark');
                themeToggleSwitch.classList.remove('active');
            }
            
            // Smooth transition effect
            document.body.style.transition = 'all 0.3s ease';
            setTimeout(() => {
                document.body.style.transition = '';
            }, 300);
        }

        // Sidebar Toggle
        function toggleSidebar() {
            sidebarCollapsed = !sidebarCollapsed;
            localStorage.setItem('sidebarCollapsed', sidebarCollapsed);
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }

        // Mobile Sidebar Toggle
        function toggleMobileSidebar() {
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
        }

        // Close Mobile Sidebar
        function closeMobileSidebar() {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Show Project Form
        function showProjectForm() {
            projectForm.classList.remove('hidden');
            projectForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Hide Project Form
        function hideProjectForm() {
            projectForm.classList.add('hidden');
        }

        // Show Premium Notification
        function showPremiumNotification(message, type = 'success') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                background: isDarkMode ? '#1E293B' : '#FFFFFF',
                color: isDarkMode ? '#FFFFFF' : '#1F2937',
                customClass: {
                    popup: 'premium-toast'
                },
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
            
            const icons = {
                success: 'success',
                error: 'error',
                info: 'info',
                warning: 'warning'
            };
            
            Toast.fire({
                icon: icons[type] || 'info',
                title: message,
                iconColor: type === 'success' ? '#10B981' : 
                          type === 'error' ? '#EF4444' :
                          type === 'warning' ? '#F59E0B' : '#3B82F6'
            });
        }

        // Enhanced Drag and Drop
        let draggedElement = null;
        let dragCounter = 0;

        function handleDragStart(e) {
            draggedElement = e.target;
            e.target.style.opacity = '0.5';
            e.target.style.transform = 'rotate(5deg) scale(1.05)';
            
            // Add dragging class to all drop zones
            document.querySelectorAll('.glass-card').forEach(zone => {
                if (zone.querySelector('h3')) {
                    zone.classList.add('drop-zone-active');
                }
            });
        }

        function handleDragEnd(e) {
            e.target.style.opacity = '';
            e.target.style.transform = '';
            
            // Remove dragging classes
            document.querySelectorAll('.glass-card').forEach(zone => {
                zone.classList.remove('drop-zone-active', 'drop-zone-hover');
            });
            
            draggedElement = null;
            dragCounter = 0;
        }

        function handleDragOver(e) {
            e.preventDefault();
        }

        function handleDragEnter(e) {
            e.preventDefault();
            dragCounter++;
            if (e.currentTarget.querySelector('h3')) {
                e.currentTarget.classList.add('drop-zone-hover');
            }
        }

        function handleDragLeave(e) {
            dragCounter--;
            if (dragCounter === 0 && e.currentTarget.querySelector('h3')) {
                e.currentTarget.classList.remove('drop-zone-hover');
            }
        }

        function handleDrop(e) {
            e.preventDefault();
            dragCounter = 0;
            
            const dropZone = e.currentTarget;
            if (dropZone.querySelector('h3') && draggedElement) {
                const statusHeader = dropZone.querySelector('h3');
                const newStatus = statusHeader.textContent.trim();
                const projectTitle = draggedElement.querySelector('h4').textContent;
                
                // Add the dragged element to the drop zone
                const itemsContainer = dropZone.querySelector('.space-y-4');
                if (itemsContainer) {
                    itemsContainer.appendChild(draggedElement);
                    
                    // Update the counters
                    updateKanbanCounters();
                    
                    // Show success notification
                    showPremiumNotification(`"${projectTitle}" moved to ${newStatus}`, 'success');
                    
                    // Here you would typically make an API call to update the backend
                    console.log(`Project "${projectTitle}" moved to ${newStatus}`);
                }
            }
            
            // Remove all drag-related classes
            document.querySelectorAll('.glass-card').forEach(zone => {
                zone.classList.remove('drop-zone-active', 'drop-zone-hover');
            });
        }

        function updateKanbanCounters() {
            const columns = document.querySelectorAll('.glass-card');
            columns.forEach(column => {
                const header = column.querySelector('h3');
                const counter = column.querySelector('span');
                const items = column.querySelectorAll('.space-y-4 > .glass-card');
                
                if (header && counter && header.textContent.includes('Pending' || 'In Progress' || 'Completed')) {
                    counter.textContent = items.length;
                }
            });
        }

        // Initialize drag and drop
        function initializeDragAndDrop() {
            const draggableItems = document.querySelectorAll('[draggable="true"]');
            const dropZones = document.querySelectorAll('.glass-card');
            
            draggableItems.forEach(item => {
                item.addEventListener('dragstart', handleDragStart);
                item.addEventListener('dragend', handleDragEnd);
            });
            
            dropZones.forEach(zone => {
                if (zone.querySelector('h3')) {
                    zone.addEventListener('dragover', handleDragOver);
                    zone.addEventListener('dragenter', handleDragEnter);
                    zone.addEventListener('dragleave', handleDragLeave);
                    zone.addEventListener('drop', handleDrop);
                }
            });
        }

        // Add premium CSS for drag and drop
        const dragStyles = `
            .drop-zone-active {
                border: 2px dashed #FFD700 !important;
                background: linear-gradient(135deg, rgba(255, 215, 0, 0.05), rgba(255, 165, 0, 0.03)) !important;
                transform: scale(1.02);
            }
            
            .drop-zone-hover {
                border: 2px solid #FFD700 !important;
                background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 165, 0, 0.05)) !important;
                box-shadow: 0 0 30px rgba(255, 215, 0, 0.3) !important;
                transform: scale(1.05);
            }
            
            .premium-toast {
                border-radius: 16px !important;
                backdrop-filter: blur(20px) !important;
                border: 1px solid rgba(255, 215, 0, 0.2) !important;
            }
        `;
        
        const styleSheet = document.createElement('style');
        styleSheet.textContent = dragStyles;
        document.head.appendChild(styleSheet);

        // Event Listeners
        sidebarToggle?.addEventListener('click', toggleSidebar);
        mobileMenuButton?.addEventListener('click', toggleMobileSidebar);
        overlay?.addEventListener('click', closeMobileSidebar);
        themeToggle?.addEventListener('click', toggleTheme);
        addProjectBtn?.addEventListener('click', showProjectForm);
        cancelProjectBtn?.addEventListener('click', hideProjectForm);
        closeFormBtn?.addEventListener('click', hideProjectForm);

        // Initialize on DOM load
        document.addEventListener('DOMContentLoaded', function() {
            initializeTheme();
            initializeSidebar();
            initializeDragAndDrop();
            
            // Welcome message
            setTimeout(() => {
                showPremiumNotification('Welcome to your Premium Dashboard!', 'info');
            }, 1500);
            
            // Add smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';
            
            // Add intersection observer for animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe all cards for scroll animations
            document.querySelectorAll('.premium-card, .glass-card, .stat-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                closeMobileSidebar();
            }
        });

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + B to toggle sidebar
            if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
                e.preventDefault();
                toggleSidebar();
            }
            
            // Ctrl/Cmd + D to toggle dark mode
            if ((e.ctrlKey || e.metaKey) && e.key === 'd') {
                e.preventDefault();
                toggleTheme();
            }
            
            // Ctrl/Cmd + N to add new project
            if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                showProjectForm();
            }
            
            // Escape to close modals
            if (e.key === 'Escape') {
                hideProjectForm();
                closeMobileSidebar();
            }
        });
    </script>
</body>
</html>