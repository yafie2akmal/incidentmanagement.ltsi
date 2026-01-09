@extends('layouts.app')

@section('title', 'Create Incident')

@section('content')
<div class="container" style="max-width: 800px;">
    <h4 class="mb-4">Create New Incident</h4>

    <form method="POST" action="{{ route('incidents.store') }}">
        @csrf

        {{-- Incident Number --}}
        <div class="mb-3">
            <label class="form-label">Incident Number</label>
            <input class="form-control" value="Auto Generated" disabled>
        </div>

        {{-- Raised By --}}
        <div class="mb-3">
            <label class="form-label">Incident Raised By</label>
            <input type="text" name="raised_by" class="form-control">
        </div>

        {{-- Location --}}
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control">
        </div>

        {{-- Major & SLA --}}
        <div class="row mb-3">
            <div class="col">
                <div class="form-check">
                    <input type="checkbox" name="is_major" value="1" class="form-check-input">
                    <label class="form-check-label">Major Incident</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input type="checkbox" name="sla_breached" value="1" class="form-check-input">
                    <label class="form-check-label">SLA Breached</label>
                </div>
            </div>
        </div>

        {{-- Date & Time --}}
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Incident Date</label>
                <input type="date" name="incident_date" class="form-control">
            </div>
            <div class="col">
                <label class="form-label">Incident Time</label>
                <input type="time" name="incident_time" class="form-control">
            </div>
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">Category *</label>
            <select id="category" name="category" class="form-control" required>
                <option value="">Select category</option>
                <option value="Network">Network</option>
                <option value="Software">Software</option>
                <option value="Hardware">Hardware</option>
                <option value="Security">Security</option>
                <option value="Other">Other</option>
            </select>
        </div>

        {{-- Subcategory --}}
        <div class="mb-3" id="subcategory-wrapper">
            <label class="form-label">Subcategory</label>
            <select id="subcategory" name="subcategory" class="form-control" disabled>
                <option value="">Select subcategory</option>
            </select>
        </div>

        {{-- Manual Input --}}
        <div class="mb-3" id="manual-input-wrapper" style="display: none;">
            <label class="form-label">Specify Subcategory *</label>
            <input type="text" id="manual_subcategory" name="manual_subcategory" class="form-control" placeholder="Enter subcategory manually">
        </div>

        <!-- {{-- Service Impacted --}}
        <div class="mb-3">
            <label class="form-label">IT Service Impacted</label>
            <select name="service_impacted" class="form-control">
                <option>Network</option>
                <option>Email</option>
                <option>Application</option>
                <option>Security</option>
                <option>Other</option>
            </select>
        </div> -->

        {{-- Priority --}}
        <div class="mb-3">
            <label class="form-label">Priority *</label>
            <select class="form-control" name="priority" required>
                <option value="">Select Priority</option>
                <option>Low</option>
                <option>Medium</option>
                <option>High</option>
                <option>Critical</option>
            </select>
        </div>

        {{-- State --}}
        <div class="mb-3">
            <label class="form-label">State *</label>
            <select class="form-control" name="state" required>
                <option>New</option>
                <option>In Progress</option>
                <option>Resolved</option>
                <option>Closed</option>
            </select>
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control"></textarea>
        </div>

        <button class="btn btn-primary w-100">Save Incident</button>
    </form>
</div>

{{-- Subcategory Script --}}
<script>
const subcategories = {
    Network: ['VPN', 'WiFi', 'Internet', 'LAN', 'Other'],
    Software: ['Application', 'Operating System', 'License', 'Bug', 'Other'],
    Hardware: ['Laptop', 'PC', 'Printer', 'Peripheral', 'Other'],
    Security: ['Access', 'Firewall', 'Malware', 'Phishing', 'Other'],
};

const categoryEl = document.getElementById('category');
const subcategoryEl = document.getElementById('subcategory');
const subWrapper = document.getElementById('subcategory-wrapper');
const manualWrapper = document.getElementById('manual-input-wrapper');
const manualInput = document.getElementById('manual_subcategory');

function toggleManualInput(show) {
    if (show) {
        manualWrapper.style.display = 'block';
        manualInput.required = true;
    } else {
        manualWrapper.style.display = 'none';
        manualInput.required = false;
        manualInput.value = '';
    }
}

categoryEl.addEventListener('change', function () {
    const val = this.value;
    
    // Reset Subcategory
    subcategoryEl.innerHTML = '<option value="">Select subcategory</option>';
    
    if (val === 'Other') {
        // Jika Category Other: Sembunyikan dropdown sub, munculkan input manual
        subWrapper.style.display = 'none';
        subcategoryEl.required = false;
        toggleManualInput(true);
    } else {
        // Jika Category Normal: Munculkan dropdown sub, sembunyikan input manual
        subWrapper.style.display = 'block';
        subcategoryEl.disabled = true;
        toggleManualInput(false);

        if (subcategories[val]) {
            subcategories[val].forEach(item => {
                const opt = document.createElement('option');
                opt.value = item;
                opt.textContent = item;
                subcategoryEl.appendChild(opt);
            });
            subcategoryEl.disabled = false;
            subcategoryEl.required = true;
        }
    }
});

subcategoryEl.addEventListener('change', function() {
    // Jika di dalam subcategory dipilih 'Other'
    if (this.value === 'Other') {
        toggleManualInput(true);
    } else if (categoryEl.value !== 'Other') {
        toggleManualInput(false);
    }
});
</script>
@endsection
