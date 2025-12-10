@extends('layouts.seller')

@section('title', 'Store Profile - Seller')

@section('content')
<style>
    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    .profile-card {
        background: white;
        padding: 2rem;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .form-input, .form-textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-input:focus, .form-textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }

    .btn-save {
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
    }

    .document-upload {
        border: 2px dashed #e5e7eb;
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .document-upload:hover {
        border-color: #3b82f6;
        background: #f9fafb;
    }
</style>

<h1 class="page-title">🏪 Store Profile</h1>

<div class="profile-card">
    <h3 style="font-size: 1.3rem; font-weight: 700; color: #1f2937; margin-bottom: 1.5rem;">Store Information</h3>
    
    <form>
        <div class="form-group">
            <label class="form-label">Store Name</label>
            <input type="text" class="form-input" value="MediCare Pharmacy" placeholder="Enter store name">
        </div>

        <div class="form-group">
            <label class="form-label">Owner Name</label>
            <input type="text" class="form-input" value="John Seller" placeholder="Enter owner name">
        </div>

        <div class="form-group">
            <label class="form-label">License/Registration Number</label>
            <input type="text" class="form-input" value="MED-LIC-2023-001" placeholder="Enter license number">
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-input" value="seller@medicare.com" placeholder="Enter email">
        </div>

        <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="tel" class="form-input" value="+1 234 567 8900" placeholder="Enter phone number">
        </div>

        <div class="form-group">
            <label class="form-label">Address</label>
            <textarea class="form-textarea" placeholder="Enter store address">123 Medical Street, Healthcare City, HC 12345</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Upload Documents (License, ID)</label>
            <div class="document-upload">
                <i class="bi bi-cloud-upload" style="font-size: 3rem; color: #3b82f6;"></i>
                <p style="margin: 1rem 0 0 0; color: #6b7280;">Click to upload or drag and drop</p>
                <small style="color: #9ca3af;">PDF, JPG, PNG (Max 5MB)</small>
            </div>
        </div>

        <button type="submit" class="btn-save">Save Changes</button>
    </form>
</div>

<div class="profile-card">
    <h3 style="font-size: 1.3rem; font-weight: 700; color: #1f2937; margin-bottom: 1.5rem;">Change Password</h3>
    
    <form>
        <div class="form-group">
            <label class="form-label">Current Password</label>
            <input type="password" class="form-input" placeholder="Enter current password">
        </div>

        <div class="form-group">
            <label class="form-label">New Password</label>
            <input type="password" class="form-input" placeholder="Enter new password">
        </div>

        <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <input type="password" class="form-input" placeholder="Confirm new password">
        </div>

        <button type="submit" class="btn-save">Update Password</button>
    </form>
</div>

@endsection
