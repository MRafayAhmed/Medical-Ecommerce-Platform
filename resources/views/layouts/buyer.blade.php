<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Medi-Ecom - Buyer')</title>
    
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
        }
        
        /* Hide default scrollbar for cleaner look */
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
    </style>
    
    @stack('styles')
</head>
<body>
    @yield('content')
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Global notification enhancer: finds bell icons in topbar and makes them interactive -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // default samples
            const defaultNotifications = [
                { id: 1, type: 'order', title: 'Order Shipped', body: 'Order #ORD-7423 is on the way.', time: '2 hr ago', unread: true },
                { id: 2, type: 'reminder', title: 'Refill Reminder', body: 'Time to refill Amlodipine 5mg.', time: '1 day ago', unread: true },
                { id: 3, type: 'ai', title: 'Scan Complete', body: 'AI scan finished for your last prescription.', time: '3 days ago', unread: true }
            ];

            // Use a simple in-memory store with localStorage persistence
            const storeKey = 'medi_ecom_notifications';
            function loadNotifications() {
                try {
                    const fromStorage = localStorage.getItem(storeKey);
                    return fromStorage ? JSON.parse(fromStorage) : defaultNotifications.slice();
                } catch (e) {
                    return defaultNotifications.slice();
                }
            }
            function saveNotifications(list) { localStorage.setItem(storeKey, JSON.stringify(list)); }

            // helpers to render dropdown contents inside a wrapper
            function createNotificationDropdown(container) {
                if (container.querySelector('#notificationDropdown')) return container.querySelector('#notificationDropdown');
                const dropdown = document.createElement('div');
                dropdown.id = 'notificationDropdown';
                dropdown.style.display = 'none';
                dropdown.style.position = 'absolute';
                dropdown.style.right = '0';
                dropdown.style.top = '44px';
                dropdown.style.width = '360px';
                dropdown.style.background = 'white';
                dropdown.style.boxShadow = '0 6px 18px rgba(0,0,0,0.08)';
                dropdown.style.borderRadius = '12px';
                dropdown.style.overflow = 'hidden';
                dropdown.style.zIndex = '300';

                dropdown.innerHTML = `
                    <div style="display:flex; align-items:center; justify-content:space-between; padding: 12px 14px; border-bottom: 1px solid #eee;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <h4 style="margin:0; font-size:14px;">Notifications</h4>
                            <small id="notifCountText" style="color: #6c757d;">0 new</small>
                        </div>
                        <div style="display:flex; gap:8px; align-items:center;">
                            <button id="markAllReadBtn" style="background:transparent; border:none; color:#0d6efd; cursor:pointer; font-size:13px;">Mark all read</button>
                            <button id="clearAllBtn" style="background:transparent; border:none; color:#dc3545; cursor:pointer; font-size:13px;">Clear</button>
                        </div>
                    </div>
                    <div id="notificationList" style="max-height: 320px; overflow:auto; padding: 10px 12px;"></div>
                    <div style="padding: 10px 14px; border-top: 1px solid #eee; text-align:center; background:#fbfbfb;">
                        <a href="#" style="text-decoration:none; color:#0d6efd; font-weight:600;">View all notifications</a>
                    </div>
                `;

                container.appendChild(dropdown);
                return dropdown;
            }

            // Render logic shared for all dropdowns (but uses unique elements per container)
            function renderList(dropdown, notifications) {
                const listEl = dropdown.querySelector('#notificationList');
                const badge = dropdown.closest('.topbar-icon')?.querySelector('.badge');
                listEl.innerHTML = '';
                if (!notifications || notifications.length === 0) {
                    listEl.innerHTML = '<div style="padding:18px; text-align:center; color:#6c757d;">No notifications</div>';
                    if (badge) badge.style.display = 'none';
                    dropdown.querySelector('#notifCountText').textContent = '0 new';
                    return;
                }

                notifications.forEach(n => {
                    const item = document.createElement('div');
                    item.className = 'notification-item';
                    item.style.display = 'flex';
                    item.style.alignItems = 'flex-start';
                    item.style.justifyContent = 'space-between';
                    item.style.padding = '10px 8px';
                    item.style.borderBottom = '1px solid #f1f1f1';

                    const left = document.createElement('div');
                    left.style.display = 'flex'; left.style.gap = '10px'; left.style.flex = '1';

                    const icon = document.createElement('div');
                    icon.style.width = '40px'; icon.style.height = '40px'; icon.style.borderRadius = '50%'; icon.style.display = 'flex'; icon.style.alignItems = 'center'; icon.style.justifyContent = 'center'; icon.style.flexShrink = '0'; icon.style.fontSize = '18px'; icon.style.background = '#f8f9fa';
                    if (n.type === 'order') icon.innerHTML = '<i class="bi bi-cart-check" style="color: #0d6efd"></i>';
                    else if (n.type === 'reminder') icon.innerHTML = '<i class="bi bi-clock-history" style="color: #ffc107"></i>';
                    else icon.innerHTML = '<i class="bi bi-robot" style="color: #667eea"></i>';

                    const content = document.createElement('div'); content.style.flex = '1';
                    const title = document.createElement('h5'); title.style.margin = '0 0 4px 0'; title.style.fontSize = '13px'; title.innerHTML = n.title + (n.unread ? ' <small style="background:#0d6efd; color:#fff; padding:2px 6px; border-radius:10px; font-weight:600; font-size:10px; margin-left:8px;">New</small>' : '');
                    const body = document.createElement('p'); body.style.margin = '0'; body.style.fontSize = '12px'; body.style.color = '#6c757d'; body.innerHTML = n.body;

                    left.appendChild(icon); content.appendChild(title); content.appendChild(body); left.appendChild(content);

                    const right = document.createElement('div'); right.style.display = 'flex'; right.style.flexDirection = 'column'; right.style.alignItems = 'flex-end'; right.style.gap = '6px'; right.style.marginLeft = '8px';
                    const time = document.createElement('div'); time.style.fontSize = '11px'; time.style.color = '#6c757d'; time.textContent = n.time;
                    const actions = document.createElement('div'); actions.style.display = 'flex'; actions.style.gap = '6px';
                    const mark = document.createElement('button'); mark.textContent = n.unread ? 'Mark' : 'Read'; mark.setAttribute('data-action', 'mark'); mark.setAttribute('data-id', n.id); mark.style.fontSize = '12px'; mark.style.border = 'none'; mark.style.background = 'transparent'; mark.style.cursor = 'pointer'; mark.style.color = '#0d6efd';
                    const del = document.createElement('button'); del.innerHTML = '<i class="bi bi-x-lg"></i>'; del.setAttribute('data-action', 'delete'); del.setAttribute('data-id', n.id); del.style.border = 'none'; del.style.background = 'transparent'; del.style.cursor = 'pointer'; del.style.color = '#6c757d';
                    actions.appendChild(mark); actions.appendChild(del);
                    right.appendChild(time); right.appendChild(actions);

                    if (n.unread) item.style.background = 'linear-gradient(90deg, rgba(13,110,253,0.03), transparent)';
                    item.appendChild(left); item.appendChild(right);
                    listEl.appendChild(item);
                });

                const unread = notifications.filter(n => n.unread).length;
                dropdown.querySelector('#notifCountText').textContent = `${unread} new`;
                if (badge) {
                    if (unread > 0) badge.style.display = 'inline-block'; else badge.style.display = 'none';
                    badge.textContent = unread;
                }
            }

            // Enhance each bell in the topbar
            document.querySelectorAll('.topbar-icon').forEach(function(iconEl, idx) {
                // only upgrade bell icons
                if (!iconEl.querySelector('.bi.bi-bell')) return;
                if (iconEl.dataset.notificationEnhanced) return;
                iconEl.dataset.notificationEnhanced = '1';

                // make container position relative so dropdown positions correctly
                iconEl.style.position = iconEl.style.position || 'relative';

                // ensure badge exists
                let badge = iconEl.querySelector('.badge');
                if (!badge) {
                    badge = document.createElement('span'); badge.className = 'badge'; badge.id = 'notifBadge'; badge.textContent = '0'; iconEl.appendChild(badge);
                } else {
                    badge.id = 'notifBadge';
                }

                const dropdown = createNotificationDropdown(iconEl);

                // load notifications (shared store)
                let notifications = loadNotifications();

                // initial render
                renderList(dropdown, notifications);

                // toggle
                iconEl.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
                    renderList(dropdown, notifications);
                });

                // actions inside dropdown
                dropdown.addEventListener('click', function(e) {
                    const actionEl = e.target.closest('[data-action]');
                    if (!actionEl) return;
                    const action = actionEl.getAttribute('data-action');
                    const id = parseInt(actionEl.getAttribute('data-id'));
                    if (action === 'mark') {
                        notifications = notifications.map(n => n.id === id ? Object.assign({}, n, { unread: false }) : n);
                        saveNotifications(notifications);
                        renderList(dropdown, notifications);
                    } else if (action === 'delete') {
                        notifications = notifications.filter(n => n.id !== id);
                        saveNotifications(notifications);
                        renderList(dropdown, notifications);
                    }
                });

                dropdown.querySelector('#markAllReadBtn').addEventListener('click', function(e) {
                    e.stopPropagation();
                    notifications = notifications.map(n => Object.assign({}, n, { unread: false }));
                    saveNotifications(notifications);
                    renderList(dropdown, notifications);
                });

                dropdown.querySelector('#clearAllBtn').addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (!confirm('Clear all notifications?')) return;
                    notifications = [];
                    saveNotifications(notifications);
                    renderList(dropdown, notifications);
                });

                // click outside to close
                document.addEventListener('click', function(ev) {
                    if (!iconEl.contains(ev.target)) dropdown.style.display = 'none';
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
