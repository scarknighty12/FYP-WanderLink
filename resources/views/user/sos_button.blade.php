@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Emergency Button</h2>

<p class="section-title" style="margin-top:10px;">
    Feel unsafe? <strong>Tap the button below</strong> to alert your emergency contacts
</p>

<p style="color:#555; margin-top:4px;">
    Need to update your contacts?
    <a href="{{ route('emergency.contacts.index') }}" style="text-decoration: underline; color:#333;">
        Manage your emergency contacts
    </a>
</p>

<!-- STATUS ALERTS -->
<div id="sos-alert-container" style="margin: 20px 0;"></div>

<!-- SOS BUTTON -->
<div class="sos-container">
    <button id="sos-button" class="sos-button" onclick="triggerSOS()">SOS</button>
    <div id="sos-loading" class="sos-loading" style="display: none;">
        <div class="spinner"></div>
        <p>Sending emergency alerts...</p>
    </div>
</div>

<!-- VIEW CONTACTS BUTTON -->
<a href="{{ route('emergency.contacts.index') }}" class="add-emergency-btn">
    View Emergency Contacts
</a>

<!-- INFO PANEL -->
<div class="sos-info-panel" style="margin-top: 30px; padding: 20px; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b;">
    <h3 style="margin-top: 0; color: #92400e;">How it works:</h3>
    <ul style="margin-bottom: 0; padding-left: 20px;">
        <li>Clicking SOS will immediately email all your emergency contacts</li>
        <li>They will receive your name and contact information</li>
        <li>There is a 2-minute cooldown between alerts to prevent spam</li>
        <li>Make sure your emergency contacts are up to date!</li>
    </ul>
</div>

@endsection

@push('scripts')
<script>
let isSending = false;

function showAlert(message, type = 'info') {
    const container = document.getElementById('sos-alert-container');
    const bgColor = type === 'error' ? '#fee2e2' : '#d1fae5';
    const borderColor = type === 'error' ? '#dc2626' : '#059669';

    container.innerHTML = `
        <div style="background: ${bgColor}; border-left: 4px solid ${borderColor}; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
            <p style="margin: 0; font-weight: 500;">${message}</p>
        </div>
    `;

    setTimeout(() => {
        if (container.firstChild) {
            container.firstChild.style.opacity = '0';
            container.firstChild.style.transition = 'opacity 0.5s';
            setTimeout(() => container.innerHTML = '', 500);
        }
    }, 8000);
}

async function triggerSOS() {
    if (isSending) return;

    if (!confirm('Are you sure you want to send an SOS alert to all your emergency contacts?')) {
        return;
    }

    isSending = true;
    const button = document.getElementById('sos-button');
    const loading = document.getElementById('sos-loading');

    button.disabled = true;
    button.style.opacity = '0.5';
    loading.style.display = 'block';

    try {
        const response = await fetch('/sos/trigger', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({})
        });

        const data = await response.json();

        if (response.ok && data.success) {
            showAlert(`✓ ${data.message}`, 'success');
        } else if (response.status === 429) {
            showAlert(`⚠ ${data.message}`, 'error');
        } else if (response.status === 400 && data.redirect) {
            showAlert(`⚠ ${data.message}`, 'error');
            setTimeout(() => window.location.href = data.redirect, 2000);
        } else {
            showAlert(`✗ ${data.message || 'Failed to send SOS alert'}`, 'error');
        }

    } catch (error) {
        console.error('SOS Error:', error);
        showAlert('✗ Network error. Please check your connection and try again.', 'error');
    } finally {
        isSending = false;
        button.disabled = false;
        button.style.opacity = '1';
        loading.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', async function() {
    try {
        const response = await fetch('/sos/status');
        if (response.ok) {
            const data = await response.json();
            if (data.cooldown_active) {
                showAlert('⚠ SOS is on cooldown. Please wait before sending another alert.', 'error');
            }
            if (!data.has_contacts) {
                showAlert('⚠ You have no emergency contacts configured. Please add at least one.', 'error');
            }
        }
    } catch (error) {
        console.error('Status check failed:', error);
    }
});
</script>

<style>
.sos-loading { text-align: center; margin-top: 20px; }
.spinner {
    width: 40px; height: 40px;
    margin: 0 auto 15px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #dc2626;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.sos-button:disabled { cursor: not-allowed; }
#sos-button:disabled:hover { transform: scale(1); }
</style>
@endpush
