<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Medi-Ecom - Seller Portal')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 240px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            box-shadow: 4px 0 16px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-header {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            font-size: 1.1rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: -0.3px;
        }

        .sidebar-logo-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.25);
        }

        .sidebar-menu {
            padding: 0.75rem 0;
        }

        .menu-section {
            margin-bottom: 1rem;
        }

        .menu-section-title {
            padding: 0.5rem 1rem;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.4);
            margin-top: 0.5rem;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
            position: relative;
            font-size: 0.85rem;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 1.15rem;
        }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.2), transparent);
            color: white;
            font-weight: 600;
        }

        .menu-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, #3b82f6, #60a5fa);
            border-radius: 0 3px 3px 0;
        }

        .menu-item i {
            font-size: 1.1rem;
            width: 20px;
        }

        .menu-badge {
            margin-left: auto;
            background: #ef4444;
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
        }

        /* Main Content Area */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 0.6rem 1.2rem;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid #e2e8f0;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-left h2 {
            margin: 0;
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.2px;
            white-space: nowrap;
        }

        .topbar-search {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            gap: 0.6rem;
            margin-left: 2rem;
        }

        .topbar-search i {
            font-size: 0.9rem;
            color: #64748b;
        }

        .topbar-search input {
            border: none;
            background: transparent;
            outline: none;
            width: 200px;
            font-size: 0.85rem;
            color: #0f172a;
        }

        .topbar-search input::placeholder {
            color: #94a3b8;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .topbar-icon {
            width: 32px;
            height: 32px;
            background: #f1f5f9;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .topbar-icon:hover {
            background: #e2e8f0;
        }

        .topbar-icon i {
            font-size: 0.9rem;
            color: #475569;
        }

        .badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-size: 0.55rem;
            font-weight: 700;
            padding: 0.12rem 0.3rem;
            border-radius: 6px;
            min-width: 16px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(239, 68, 68, 0.15);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.8rem;
            background: #f8fafc;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #e2e8f0;
        }

        .user-profile:hover {
            background: #f1f5f9;
            border-color: #cbd5e0;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.75rem;
            box-shadow: 0 1px 3px rgba(30, 64, 175, 0.1);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 700;
            font-size: 0.75rem;
            color: #0f172a;
            letter-spacing: -0.2px;
            line-height: 1.1;
        }

        .user-role {
            font-size: 0.65rem;
            color: #64748b;
            font-weight: 600;
            line-height: 1;
        }

        /* Content Container */
        .content-container {
            padding: 1rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 0.5rem 0.8rem;
            }

            .content-container {
                padding: 0.8rem;
            }

            .topbar-left h2 {
                font-size: 0.85rem;
            }

            @media (max-width: 480px) {
                .user-info {
                    display: none;
                }

                .sidebar-logo-icon {
                    width: 30px;
                    height: 30px;
                    font-size: 16px;
                }
            }
        }

            .topbar {
                padding: 1rem;
            }

            .content-container {
                padding: 1rem;
            }

            .user-info {
                display: none;
            }
        }

    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('seller.dashboard') }}" class="sidebar-logo">
                <div class="sidebar-logo-icon">🏪</div>
                <span>Medi-Ecom</span>
            </a>
        </div>

        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-section-title">Main</div>
                <a href="{{ route('seller.dashboard') }}" class="menu-item {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('seller.orders') }}" class="menu-item {{ request()->routeIs('seller.orders') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Orders</span>
                    <span class="menu-badge">28</span>
                </a>
                <a href="{{ route('seller.inventory') }}" class="menu-item {{ request()->routeIs('seller.inventory') ? 'active' : '' }}">
                    <i class="bi bi-boxes"></i>
                    <span>Inventory</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Business</div>
                <a href="{{ route('seller.financial') }}" class="menu-item {{ request()->routeIs('seller.financial') ? 'active' : '' }}">
                    <i class="bi bi-currency-dollar"></i>
                    <span>Financial</span>
                </a>
                <a href="{{ route('seller.analytics') }}" class="menu-item {{ request()->routeIs('seller.analytics') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i>
                    <span>Analytics</span>
                </a>
                <a href="{{ route('seller.shipping') }}" class="menu-item {{ request()->routeIs('seller.shipping') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i>
                    <span>Shipping</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Support</div>
                <a href="{{ route('seller.messages') }}" class="menu-item {{ request()->routeIs('seller.messages') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i>
                    <span>Messages</span>
                    <span class="menu-badge">3</span>
                </a>
                <a href="{{ route('seller.notifications') }}" class="menu-item {{ request()->routeIs('seller.notifications') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span>Notifications</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Account</div>
                <a href="{{ route('seller.profile') }}" class="menu-item {{ request()->routeIs('seller.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span>Store Profile</span>
                </a>
                <a href="{{ route('seller.settings') }}" class="menu-item {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
                <a href="{{ route('seller.login') }}" class="menu-item">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <h2>@yield('topbar_title', 'Seller Portal')</h2>
                <div class="topbar-search">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Search products, orders...">
                </div>
            </div>

            <div class="topbar-right">
                <div class="topbar-icon">
                    <i class="bi bi-bell"></i>
                    <span class="badge">5</span>
                </div>

                <div class="topbar-icon">
                    <i class="bi bi-chat-dots"></i>
                    <span class="badge">3</span>
                </div>

                <div class="user-profile">
                    <div class="user-avatar">SS</div>
                    <div class="user-info">
                        <div class="user-name">Seller Store</div>
                        <div class="user-role">Premium Seller</div>
                    </div>
                    <i class="bi bi-chevron-down" style="color: #6b7280; font-size: 0.85rem;"></i>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-container">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Notification functionality
        document.addEventListener('DOMContentLoaded', function() {
            const notificationBells = document.querySelectorAll('.topbar-icon .bi-bell');
            
            notificationBells.forEach(bell => {
                bell.closest('.topbar-icon').addEventListener('click', function(e) {
                    e.stopPropagation();
                    window.location.href = "{{ route('seller.notifications') }}";
                });
            });

            // Message icon functionality
            const messageIcons = document.querySelectorAll('.topbar-icon .bi-chat-dots');
            
            messageIcons.forEach(icon => {
                icon.closest('.topbar-icon').addEventListener('click', function(e) {
                    e.stopPropagation();
                    window.location.href = "{{ route('seller.messages') }}";
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
