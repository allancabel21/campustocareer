@extends('layouts.dashboard')

@section('title', 'Yearbook Subscriptions Management')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-4 mb-6">
            <div class="p-4 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl shadow-lg">
                <i class="fas fa-book text-white text-3xl"></i>
            </div>
            <div>
                <h1 class="text-4xl font-display font-bold text-gradient mb-2">Yearbook Subscriptions Management</h1>
                <p class="text-lg text-gray-600 font-body">Manage yearbook subscription applications and payments from graduating students</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg">
                    <div class="text-white text-2xl font-bold">📋</div>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ $stats['total'] }}</h3>
                    <p class="text-sm text-gray-600 font-medium">Total Subscriptions</p>
                </div>
            </div>
        </div>

        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl shadow-lg">
                    <div class="text-white text-2xl font-bold">⏳</div>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ $stats['pending'] }}</h3>
                    <p class="text-sm text-gray-600 font-medium">Pending</p>
                </div>
            </div>
        </div>

        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl shadow-lg">
                    <div class="text-white text-2xl font-bold">💳</div>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ $stats['paid'] }}</h3>
                    <p class="text-sm text-gray-600 font-medium">Paid</p>
                </div>
            </div>
        </div>

        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl shadow-lg">
                    <div class="text-white text-2xl font-bold">✅</div>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ $stats['verified'] }}</h3>
                    <p class="text-sm text-gray-600 font-medium">Verified</p>
                </div>
            </div>
        </div>

        <div class="card-enhanced p-6">
            <div class="flex items-center">
                <div class="p-3 bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg">
                    <div class="text-white text-2xl font-bold">❌</div>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-display font-bold text-gray-900">{{ $stats['cancelled'] }}</h3>
                    <p class="text-sm text-gray-600 font-medium">Cancelled</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Options -->
    <div class="card-enhanced p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
            <h3 class="text-lg font-display font-semibold text-gray-900">Filter & Search</h3>
            <div class="flex flex-wrap gap-3">
                <select id="statusFilter" class="input-enhanced text-sm">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="verified">Verified</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                
                <select id="paymentFilter" class="input-enhanced text-sm">
                    <option value="">All Payment Methods</option>
                    <option value="gcash">GCash</option>
                    <option value="paymaya">PayMaya</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="cash">Cash</option>
                    <option value="other">Other</option>
                </select>

                <input type="text" id="searchInput" placeholder="Search by name..." 
                       class="input-enhanced text-sm min-w-[200px]">
            </div>
        </div>
    </div>

    <!-- Subscriptions Table -->
    <div class="table-enhanced">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="text-left">Student</th>
                        <th class="text-left">Yearbook Year</th>
                        <th class="text-left">Amount</th>
                        <th class="text-left">Payment</th>
                        <th class="text-left">Status</th>
                        <th class="text-left">Date</th>
                        <th class="text-left">Actions</th>
                    </tr>
                </thead>
                <tbody id="subscriptionsTableBody">
                    @forelse($subscriptions as $subscription)
                    <tr class="subscription-row transition-colors duration-200" 
                        data-status="{{ $subscription->status }}" 
                        data-payment-method="{{ $subscription->payment_method }}">
                        <td class="whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg overflow-hidden">
                                        @if($subscription->graduate && $subscription->graduate->profile_picture)
                                            <img src="{{ asset('storage/' . $subscription->graduate->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-user text-white text-lg"></i>
                                        @endif
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-display font-semibold text-gray-900">
                                        {{ $subscription->full_name ?? ($subscription->graduate ? $subscription->graduate->first_name . ' ' . $subscription->graduate->last_name : 'N/A') }}
                                    </div>
                                    <div class="text-sm text-gray-500 font-body">
                                        {{ $subscription->student_id ?? ($subscription->graduate ? $subscription->graduate->student_id : 'N/A') }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap">
                            <span class="text-sm font-body text-gray-900">{{ $subscription->yearbook_year ?? 'N/A' }}</span>
                        </td>
                        <td class="whitespace-nowrap">
                            <span class="text-lg font-display font-bold text-gray-900">{{ $subscription->formatted_amount }}</span>
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="flex items-center">
                                @if($subscription->payment_method === 'gcash')
                                    <i class="fas fa-mobile-alt text-green-600 mr-2"></i>
                                @elseif($subscription->payment_method === 'bank_transfer')
                                    <i class="fas fa-university text-blue-600 mr-2"></i>
                                @elseif($subscription->payment_method === 'paymaya')
                                    <i class="fas fa-wallet text-purple-600 mr-2"></i>
                                @else
                                    <i class="fas fa-money-bill text-gray-600 mr-2"></i>
                                @endif
                                <span>{{ $subscription->payment_method_label }}</span>
                            </div>
                            @if($subscription->payment_reference)
                            <div class="text-xs text-gray-400 mt-1">
                                <strong>Ref:</strong> {{ $subscription->payment_reference }}
                            </div>
                            @endif
                            @if($subscription->payment_date)
                            <div class="text-xs text-gray-400">
                                <i class="fas fa-clock mr-1"></i>{{ $subscription->payment_date->format('M d, Y g:i A') }}
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($subscription->status === 'verified') bg-green-100 text-green-800
                                @elseif($subscription->status === 'paid') bg-blue-100 text-blue-800
                                @elseif($subscription->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $subscription->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div>{{ $subscription->subscription_date ? $subscription->subscription_date->format('M d, Y') : 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button onclick="viewSubscriptionDetails({{ $subscription->id }})" class="text-blue-600 hover:text-blue-900" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                @if($subscription->payment_proof)
                                <button onclick="viewPaymentProof('{{ $subscription->payment_proof }}')" class="text-green-600 hover:text-green-900" title="View Payment Proof">
                                    <i class="fas fa-image"></i>
                                </button>
                                @endif
                                
                                @if($subscription->status === 'pending' && $subscription->payment_proof)
                                    <button onclick="confirmPayment({{ $subscription->id }})" class="text-blue-600 hover:text-blue-900" title="Confirm Payment">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button onclick="rejectSubscription({{ $subscription->id }})" class="text-red-600 hover:text-red-900" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                                
                                @if($subscription->status === 'paid')
                                    <button onclick="verifySubscription({{ $subscription->id }})" class="text-green-600 hover:text-green-900" title="Verify">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="rejectSubscription({{ $subscription->id }})" class="text-red-600 hover:text-red-900" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                                
                                <button onclick="deleteSubscription({{ $subscription->id }})" class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-500 font-body">No yearbook subscriptions found.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $subscriptions->links() }}
        </div>
    </div>
</div>

<!-- Subscription Details Modal -->
<div id="subscriptionModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="card-enhanced max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-display font-bold text-gray-900">Subscription Details</h3>
                    <button onclick="closeSubscriptionModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="subscriptionDetails">
                    <!-- Subscription details will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Proof Modal -->
<div id="paymentProofModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="card-enhanced max-w-2xl w-full">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-display font-bold text-gray-900">Payment Proof</h3>
                    <button onclick="closePaymentProofModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="paymentProofImage" class="text-center">
                    <!-- Payment proof image will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verification Modal -->
<div id="verificationModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="card-enhanced max-w-md w-full mx-4">
            <div class="p-8">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="text-center mb-8">
                    <h3 class="text-xl font-display font-bold text-gray-900 mb-3">Verify Subscription</h3>
                    <p class="text-gray-600 font-body">Are you sure you want to verify this yearbook subscription?</p>
                </div>
                <form id="verificationForm" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label for="verification_notes" class="block text-sm font-display font-semibold text-gray-700 mb-2">Notes (Optional)</label>
                        <textarea id="verification_notes" name="notes" rows="3" 
                                  class="input-enhanced w-full" 
                                  placeholder="Add any notes about the verification..."></textarea>
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeVerificationModal()" 
                                class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition-colors font-display font-semibold">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors font-display font-semibold">
                            Verify
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div id="rejectionModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="card-enhanced max-w-md w-full mx-4">
            <div class="p-8">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="text-center mb-8">
                    <h3 class="text-xl font-display font-bold text-gray-900 mb-3">Reject Subscription</h3>
                    <p class="text-gray-600 font-body">Please provide a reason for rejecting this subscription.</p>
                </div>
                <form id="rejectionForm" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label for="rejection_notes" class="block text-sm font-display font-semibold text-gray-700 mb-2">Reason for Rejection *</label>
                        <textarea id="rejection_notes" name="notes" rows="3" required
                                  class="input-enhanced w-full" 
                                  placeholder="Please explain why this subscription is being rejected..."></textarea>
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeRejectionModal()" 
                                class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition-colors font-display font-semibold">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors font-display font-semibold">
                            Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let currentSubscriptionId = null;

function viewSubscriptionDetails(subscriptionId) {
    currentSubscriptionId = subscriptionId;
    fetch(`/admin/yearbook-subscriptions/${subscriptionId}/details`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Load subscription details view
                window.location.href = `/admin/yearbook-subscriptions/${subscriptionId}`;
            } else {
                alert('Error loading subscription details');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading subscription details');
        });
}

function closeSubscriptionModal() {
    document.getElementById('subscriptionModal').classList.add('hidden');
    currentSubscriptionId = null;
}

function viewPaymentProof(paymentProofPath) {
    document.getElementById('paymentProofImage').innerHTML = 
        `<img src="{{ asset('storage') }}/${paymentProofPath}" alt="Payment Proof" class="max-w-full h-auto rounded-lg shadow-lg">`;
    document.getElementById('paymentProofModal').classList.remove('hidden');
}

function closePaymentProofModal() {
    document.getElementById('paymentProofModal').classList.add('hidden');
}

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
    currentSubscriptionId = subscriptionId;
    document.getElementById('verificationForm').action = `/admin/yearbook-subscriptions/${subscriptionId}/verify`;
    document.getElementById('verificationModal').classList.remove('hidden');
}

function closeVerificationModal() {
    document.getElementById('verificationModal').classList.add('hidden');
    currentSubscriptionId = null;
}

function rejectSubscription(subscriptionId) {
    currentSubscriptionId = subscriptionId;
    document.getElementById('rejectionForm').action = `/admin/yearbook-subscriptions/${subscriptionId}/reject`;
    document.getElementById('rejectionModal').classList.remove('hidden');
}

function closeRejectionModal() {
    document.getElementById('rejectionModal').classList.add('hidden');
    currentSubscriptionId = null;
}

function deleteSubscription(subscriptionId) {
    if (confirm('Are you sure you want to delete this subscription? This action cannot be undone.')) {
        fetch(`/admin/yearbook-subscriptions/${subscriptionId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (response.redirected) {
                window.location.href = response.url;
            } else {
                return response.json();
            }
        })
        .then(data => {
            if (data && data.success) {
                alert(data.message);
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            location.reload();
        });
    }
}

// Filter functionality
document.getElementById('statusFilter').addEventListener('change', filterSubscriptions);
document.getElementById('paymentFilter').addEventListener('change', filterSubscriptions);
document.getElementById('searchInput').addEventListener('input', filterSubscriptions);

function filterSubscriptions() {
    const statusFilter = document.getElementById('statusFilter').value;
    const paymentFilter = document.getElementById('paymentFilter').value;
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    
    const rows = document.querySelectorAll('.subscription-row');
    
    rows.forEach(row => {
        const status = row.dataset.status;
        const paymentMethod = row.dataset.paymentMethod;
        const studentName = row.querySelector('td:first-child').textContent.toLowerCase();
        
        const statusMatch = !statusFilter || status === statusFilter;
        const paymentMatch = !paymentFilter || paymentMethod === paymentFilter;
        const searchMatch = !searchInput || studentName.includes(searchInput);
        
        if (statusMatch && paymentMatch && searchMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Handle form submissions
document.getElementById('verificationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeVerificationModal();
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
});

document.getElementById('rejectionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeRejectionModal();
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
});
</script>
@endsection


