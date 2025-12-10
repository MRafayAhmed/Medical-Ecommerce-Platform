@extends('layouts.admin')

@section('title', 'Admin Settings')

@section('content')
<style>
    .settings-container {
        display: flex;
        flex-direction: column;
        gap: 25px;
        background: #ffffff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
    }

    .settings-section {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 20px;
    }

    .settings-section:last-child {
        border-bottom: none;
    }

    .settings-section h4 {
        font-weight: 600;
        color: #0056b3;
        margin-bottom: 15px;
    }

    .settings-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    label {
        font-weight: 500;
        margin-bottom: 5px;
        display: block;
        color: #333;
    }

    input[type="text"], input[type="email"], input[type="password"], select {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .save-btn {
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 500;
        transition: background 0.3s;
    }

    .save-btn:hover {
        background: #0056b3;
    }

    .toggle-switch {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .toggle-switch input {
        width: 45px;
        height: 22px;
        -webkit-appearance: none;
        appearance: none;
        background-color: #ccc;
        border-radius: 15px;
        position: relative;
        outline: none;
        cursor: pointer;
        transition: background 0.3s;
    }

    .toggle-switch input:checked {
        background-color: #007bff;
    }

    .toggle-switch input::before {
        content: '';
        position: absolute;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        top: 2px;
        left: 2px;
        background: #fff;
        transition: 0.3s;
    }

    .toggle-switch input:checked::before {
        transform: translateX(23px);
    }

    .profile-picture {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .profile-picture img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 3px solid #007bff;
        object-fit: cover;
    }

    .btn-upload {
        background: #17a2b8;
        border: none;
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
    }

    .btn-upload:hover {
        background: #138496;
    }

    @media (max-width: 768px) {
        .settings-group {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="main-content">
    <div class="settings-container">
        <!-- Profile & Account -->
        <div class="settings-section">
            <h4>👤 Profile & Account Information</h4>
            <div class="profile-picture mb-3">
                <img src="https://via.placeholder.com/80" alt="Profile Picture">
                <button class="btn-upload">Change Picture</button>
            </div>
            <div class="settings-group">
                <div>
                    <label>Full Name</label>
                    <input type="text" placeholder="Enter full name" value="Admin User">
                </div>
                <div>
                    <label>Email Address</label>
                    <input type="email" placeholder="Enter email" value="admin@mediecom.com">
                </div>
                <div>
                    <label>Username</label>
                    <input type="text" placeholder="Enter username" value="admin123">
                </div>
                <div>
                    <label>Phone Number</label>
                    <input type="text" placeholder="+92 300 1234567">
                </div>
            </div>
        </div>

        <!-- Security Settings -->
        <div class="settings-section">
            <h4>🔐 Security Settings</h4>
            <div class="settings-group">
                <div>
                    <label>Change Password</label>
                    <input type="password" placeholder="Enter new password">
                </div>
                <div>
                    <label>Confirm Password</label>
                    <input type="password" placeholder="Confirm new password">
                </div>
                <div class="toggle-switch">
                    <input type="checkbox" id="enable2FA" checked>
                    <label for="enable2FA">Enable Two-Factor Authentication (2FA)</label>
                </div>
            </div>
        </div>

        <!-- Notification Settings -->
        <div class="settings-section">
            <h4>🔔 Notification Preferences</h4>
            <div class="settings-group">
                <div class="toggle-switch">
                    <input type="checkbox" id="emailNotif" checked>
                    <label for="emailNotif">Email Notifications</label>
                </div>
                <div class="toggle-switch">
                    <input type="checkbox" id="smsNotif">
                    <label for="smsNotif">SMS Notifications</label>
                </div>
                <div class="toggle-switch">
                    <input type="checkbox" id="orderNotif" checked>
                    <label for="orderNotif">Order Updates</label>
                </div>
                <div class="toggle-switch">
                    <input type="checkbox" id="reportNotif">
                    <label for="reportNotif">Monthly Reports</label>
                </div>
            </div>
        </div>

        <!-- System Appearance -->
        <div class="settings-section">
            <h4>🎨 Appearance & Theme</h4>
            <div class="settings-group">
                <div class="toggle-switch">
                    <input type="checkbox" id="darkModeToggle">
                    <label for="darkModeToggle">Enable Dark Mode</label>
                </div>
                <div>
                    <label>Dashboard Accent Color</label>
                    <select>
                        <option>Blue (Default)</option>
                        <option>Green</option>
                        <option>Purple</option>
                        <option>Teal</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- System Management -->
        <div class="settings-section">
            <h4>⚙️ System Management</h4>
            <div class="settings-group">
                <div>
                    <label>Data Backup</label>
                    <button class="btn-upload">Create Backup</button>
                </div>
                <div>
                    <label>API Access Key</label>
                    <input type="text" readonly value="API-KEY-1234567890">
                </div>
                <div class="toggle-switch">
                    <input type="checkbox" id="autoBackup" checked>
                    <label for="autoBackup">Enable Automatic Backups</label>
                </div>
                <div class="toggle-switch">
                    <input type="checkbox" id="maintenanceMode">
                    <label for="maintenanceMode">Activate Maintenance Mode</label>
                </div>
            </div>
        </div>

        <!-- Save Changes -->
        <div class="text-end">
            <button class="save-btn">💾 Save Changes</button>
        </div>
    </div>
</div>

<script>
document.getElementById("darkModeToggle").addEventListener("change", function() {
    document.body.style.background = this.checked ? "#0d1117" : "linear-gradient(-45deg, #1e3c72, #2a5298, #76b852, #8DC26F)";
});
</script>
@endsection
