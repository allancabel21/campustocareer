@extends('layouts.dashboard')

@section('title', 'Yearbook Subscription Details')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.yearbook-subscriptions') }}" class="text-blue-600 hover:text-blue-800 font-display font-semibold">
            <i class="fas fa-arrow-left mr-2"></i>Back to Subscriptions
        </a>
    </div>

    <div class="space-y-8">
        <!-- Subscription Header -->
        <div class="card-enhanced p-8 shadow-lg">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg">
                        <span class="text-white text-xl font-bold" style="display: inline-block; width: 24px; height: 24px; line-height: 24px; text-align: center;">
                            📚
                        </span>
                    </div>
                    <h4 class="text-2xl font-display font-bold text-gray-900">Subscription Information</h4>
                </div>
                <span class="badge-enhanced px-4 py-2 text-lg font-display font-semibold
                    @if($subscription->status === 'verified') bg-green-100 text-green-800
                    @elseif($subscription->status === 'paid') bg-blue-100 text-blue-800
                    @elseif($subscription->status === 'pending') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ $subscription->status_label }}
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Yearbook Year</label>
                    <p class="text-lg text-gray-900 font-display font-bold mt-1">{{ $subscription->yearbook_year ?? 'N/A' }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Amount</label>
                    <p class="text-lg text-gray-900 font-display font-bold mt-1">{{ $subscription->formatted_amount }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Payment Method</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->payment_method_label }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Subscription Date</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->subscription_date ? $subscription->subscription_date->format('M d, Y') : 'N/A' }}</p>
                </div>
                @if($subscription->payment_reference)
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Payment Reference</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->payment_reference }}</p>
                </div>
                @endif
                @if($subscription->payment_date)
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Payment Date</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->payment_date->format('M d, Y h:i A') }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Student Information -->
        <div class="card-enhanced p-8 shadow-lg">
            <h4 class="text-2xl font-display font-bold text-gray-900 mb-8 flex items-center">
                <div class="p-3 bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg mr-4">
                    <span class="text-white text-xl font-bold" style="display: inline-block; width: 24px; height: 24px; line-height: 24px; text-align: center;">
                        👨‍🎓
                    </span>
                </div>
                Student Information
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Full Name</label>
                    <p class="text-lg text-gray-900 font-display font-bold mt-1">{{ $subscription->full_name ?? ($subscription->graduate ? $subscription->graduate->first_name . ' ' . $subscription->graduate->last_name : 'N/A') }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Student ID</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->student_id ?? ($subscription->graduate ? $subscription->graduate->student_id : 'N/A') }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Email</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->email_address ?? ($subscription->graduate && $subscription->graduate->user ? $subscription->graduate->user->email : 'N/A') }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Contact Number</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->contact_number ?? ($subscription->graduate ? $subscription->graduate->contact_number : 'N/A') }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Course/Degree</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->course_degree ?? ($subscription->graduate ? $subscription->graduate->program : 'N/A') }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Batch Year</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->batch_year ?? ($subscription->graduate ? $subscription->graduate->batch_year : 'N/A') }}</p>
                </div>
                <div class="md:col-span-2 bg-gray-50 rounded-xl p-4">
                    <label class="text-sm font-display font-semibold text-gray-600 uppercase tracking-wide">Address</label>
                    <p class="text-lg text-gray-900 font-body mt-1">{{ $subscription->address ?? ($subscription->graduate ? $subscription->graduate->present_address : 'N/A') }}</p>
                </div>
            </div>
        </div>

        <!-- Payment Proof -->
        @if($subscription->payment_proof)
        <div class="card-enhanced p-8 shadow-lg">
            <h4 class="text-2xl font-display font-bold text-gray-900 mb-8 flex items-center">
                <div class="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg mr-4">
                    <span class="text-white text-xl font-bold" style="display: inline-block; width: 24px; height: 24px; line-height: 24px; text-align: center;">
                        💳
                    </span>
                </div>
                Payment Receipt
            </h4>
            
            <div class="text-center">
                @php
                    $extension = strtolower(pathinfo($subscription->payment_proof, PATHINFO_EXTENSION));
                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                @endphp
                @if($isImage)
                    <img src="{{ asset('storage/' . $subscription->payment_proof) }}" 
                         alt="Payment Receipt" 
                         class="max-w-full h-auto rounded-lg shadow-lg mx-auto cursor-pointer"
                         onclick="window.open('{{ asset('storage/' . $subscription->payment_proof) }}', '_blank')"
                         title="Click to view full size">
                @else
                    <div class="bg-gray-100 rounded-lg p-8 max-w-md mx-auto">
                        <i class="fas fa-file-pdf text-red-600 text-6xl mb-4"></i>
                        <p class="text-gray-700 font-semibold mb-4">Payment Receipt (PDF)</p>
                        <a href="{{ asset('storage/' . $subscription->payment_proof) }}" 
                           target="_blank" 
                           class="btn-primary inline-flex items-center">
                            <i class="fas fa-download mr-2"></i>Download PDF Receipt
                        </a>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Verification Information -->
        @if($subscription->status !== 'pending')
        <div class="card-enhanced p-8 shadow-lg">
            <h4 class="text-2xl font-display font-bold text-gray-900 mb-8 flex items-center">
                <div class="p-3 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg mr-4">
                    <span class="text-white text-xl font-bold" style="display: inline-block; width: 24px; height: 24px; line-height: 24px; text-align: center;">
                        ✅
                    </span>
                </div>
                Verification Information
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-500">Status</label>
                    <p class="text-gray-900 font-semibold">{{ $subscription->status_label }}</p>
                </div>
                @if($subscription->verifier)
                <div>
                    <label class="text-sm font-medium text-gray-500">Verified By</label>
                    <p class="text-gray-900">{{ $subscription->verifier->name }}</p>
                </div>
                @endif
                @if($subscription->verified_at)
                <div>
                    <label class="text-sm font-medium text-gray-500">Verified At</label>
                    <p class="text-gray-900">{{ $subscription->verified_at->format('M d, Y h:i A') }}</p>
                </div>
                @endif
                @if($subscription->notes)
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500">Notes</label>
                    <p class="text-gray-900">{{ $subscription->notes }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Actions -->
        @if($subscription->status === 'pending' || $subscription->status === 'paid')
        <div class="card-enhanced p-8 shadow-lg">
            <h4 class="text-2xl font-display font-bold text-gray-900 mb-8 flex items-center">
                <div class="p-3 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow-lg mr-4">
                    <span class="text-white text-xl font-bold" style="display: inline-block; width: 24px; height: 24px; line-height: 24px; text-align: center;">
                        ⚙️
                    </span>
                </div>
                Actions
            </h4>
            <div class="flex space-x-4">
                @if($subscription->status === 'pending' && $subscription->payment_proof)
                    <button onclick="confirmPayment({{ $subscription->id }})" 
                            class="btn-primary px-6 py-3">
                        <i class="fas fa-check-circle mr-2"></i>Confirm Payment
                    </button>
                @endif
                @if($subscription->status === 'paid')
                    <button onclick="verifySubscription({{ $subscription->id }})" 
                            class="btn-primary px-6 py-3">
                        <i class="fas fa-check mr-2"></i>Verify Subscription
                    </button>
                @endif
                <button onclick="rejectSubscription({{ $subscription->id }})" 
                        class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors font-display font-semibold">
                    <i class="fas fa-times mr-2"></i>Reject Subscription
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
function confirmPayment(subscriptionId) {
    if (confirm('Are you sure you want to confirm payment for this subscription?')) {
        fetch(`/admin/yearbook-subscriptions/${subscriptionId}/confirm-payment`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }
}

function verifySubscription(subscriptionId) {
    const notes = prompt('Enter verification notes (optional):');
    if (notes === null) return; // User cancelled
    
    fetch(`/admin/yearbook-subscriptions/${subscriptionId}/verify`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ notes: notes })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function rejectSubscription(subscriptionId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (!reason || reason.trim() === '') {
        alert('Rejection reason is required.');
        return;
    }
    
    fetch(`/admin/yearbook-subscriptions/${subscriptionId}/reject`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ notes: reason })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}
</script>
@endsection


