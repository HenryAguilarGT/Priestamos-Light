@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ __('messages.dashboard') }}</h1>
        <p>Bienvenido, {{ auth()->user()->name }}!</p>
    </div>
    <button onclick="showSimulatorModal()" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        {{ __('messages.loan_simulator') }}
    </button>
</div>

<div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    @if(auth()->user()->canManageUsers())
    <!-- Total Users Card (Only for Admins/Super Admins) -->
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.users') }}</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\User::count() }}</p>
    </div>
    @endif

    <!-- Customers (All roles) -->
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.customers') }}</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\Customer::count() }}</p>
    </div>

    <!-- Total Loans (All roles) -->
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_loans') }}</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\Loan::count() }}</p>
    </div>

    <!-- Active Loans (All roles) -->
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.active_loans') }}</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\Loan::where('status', 'active')->count() }}</p>
    </div>

    <!-- Pending Loans (For Loan Officials and Admins) -->
    @if(auth()->user()->canApproveLoans())
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.pending') }}</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\Loan::where('status', 'pending')->count() }}</p>
    </div>
    @endif

    <!-- Late Payments (All roles) -->
    <div class="card" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.late_payments') }}</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\PaymentSchedule::late()->count() }}</p>
    </div>
</div>

<!-- Quick Actions -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
    @if(auth()->user()->canCreateLoans())
    <a href="{{ route('admin.loans.create') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.25rem;">{{ __('messages.create_loan') }}</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">Crear nuevo préstamo</p>
            </div>
        </div>
    </a>
    @endif

    <a href="{{ route('admin.customers.create') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.25rem;">{{ __('messages.create_customer') }}</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">Agregar nuevo cliente</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.payments.late') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.25rem;">{{ __('messages.late_payments') }}</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">Ver pagos atrasados</p>
            </div>
        </div>
    </a>
</div>

<!-- Loan Simulator Modal -->
<style>
    #simulatorContent {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    @media (min-width: 768px) {
        #simulatorContent {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>
<div id="simulatorModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center; padding: 0.5rem; overflow-y: auto;">
    <div class="card" style="max-width: 900px; width: 100%; margin: auto; max-height: 95vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-size: clamp(1rem, 4vw, 1.5rem); font-weight: 700;">{{ __('messages.loan_simulator') }}</h3>
            <button onclick="hideSimulatorModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6b7280;">&times;</button>
        </div>

        <div id="simulatorContent">
            <!-- Input Form -->
            <div>
                <h4 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #374151;">{{ __('messages.loan_data') }}</h4>
                
                <div class="form-group">
                    <label class="form-label">{{ __('messages.requested_amount') }}</label>
                    <input type="number" id="simAmount" class="form-input" value="10000" step="100" min="100" oninput="calculateLoan()">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('messages.interest_rate') }} (%)</label>
                    <input type="number" id="simRate" class="form-input" value="15" step="0.1" min="0" max="100" oninput="calculateLoan()">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('messages.term') }} ({{ __('messages.months') }})</label>
                    <select id="simTerm" class="form-select" onchange="calculateLoan()">
                        <option value="1">1 {{ __('messages.month') }}</option>
                        <option value="2">2 {{ __('messages.months') }}</option>
                        <option value="3" selected>3 {{ __('messages.months') }}</option>
                        <option value="4">4 {{ __('messages.months') }}</option>
                        <option value="5">5 {{ __('messages.months') }}</option>
                        <option value="6">6 {{ __('messages.months') }}</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('messages.payment_frequency') }}</label>
                    <select id="simFrequency" class="form-select" onchange="calculateLoan()">
                        <option value="weekly">{{ __('messages.weekly') }}</option>
                        <option value="biweekly">{{ __('messages.biweekly') }}</option>
                        <option value="monthly" selected>{{ __('messages.monthly') }}</option>
                    </select>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button onclick="calculateLoan()" class="btn btn-primary" style="flex: 1;">{{ __('messages.calculate') }}</button>
                    <button onclick="resetSimulator()" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.reset') }}</button>
                </div>
            </div>

            <!-- Results Display -->
            <div>
                <h4 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #374151;">{{ __('messages.simulation_results') }}</h4>
                
                <div id="simulatorResults" style="display: none;">
                    <!-- Summary Cards -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 1rem;">
                            <div style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.total_to_pay') }}</div>
                            <div id="simTotalPay" style="font-size: 1.5rem; font-weight: 700;">Q0.00</div>
                        </div>
                        <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1rem;">
                            <div style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.total_interest') }}</div>
                            <div id="simTotalInterest" style="font-size: 1.5rem; font-weight: 700;">Q0.00</div>
                        </div>
                        <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1rem;">
                            <div style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.payment_per_period') }}</div>
                            <div id="simPayment" style="font-size: 1.5rem; font-weight: 700;">Q0.00</div>
                        </div>
                        <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1rem;">
                            <div style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.number_of_payments') }}</div>
                            <div id="simNumPayments" style="font-size: 1.5rem; font-weight: 700;">0</div>
                        </div>
                    </div>

                    <!-- Payment Schedule Preview -->
                    <div class="card" style="padding: 1rem; background: #f9fafb;">
                        <h5 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 0.75rem; color: #374151;">{{ __('messages.payment_schedule_preview') }}</h5>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <table style="width: 100%; font-size: 0.8125rem;">
                                <thead style="position: sticky; top: 0; background: #f9fafb;">
                                    <tr style="border-bottom: 2px solid #e5e7eb;">
                                        <th style="padding: 0.5rem; text-align: left;">#</th>
                                        <th style="padding: 0.5rem; text-align: right;">{{ __('messages.amount_due') }}</th>
                                        <th style="padding: 0.5rem; text-align: right;">{{ __('messages.principal') }}</th>
                                        <th style="padding: 0.5rem; text-align: right;">{{ __('messages.interest') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="simSchedule"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="simulatorPlaceholder" style="text-align: center; padding: 3rem; color: #9ca3af;">
                    <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; opacity: 0.3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <p style="font-weight: 500;">Ingresa los datos para simular</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showSimulatorModal() {
    document.getElementById('simulatorModal').style.display = 'flex';
    calculateLoan(); // Calculate with default values
}

function hideSimulatorModal() {
    document.getElementById('simulatorModal').style.display = 'none';
}

function resetSimulator() {
    document.getElementById('simAmount').value = 10000;
    document.getElementById('simRate').value = 15;
    document.getElementById('simTerm').value = 3;
    document.getElementById('simFrequency').value = 'monthly';
    calculateLoan();
}

function calculateLoan() {
    const principal = parseFloat(document.getElementById('simAmount').value) || 0;
    const monthlyRate = parseFloat(document.getElementById('simRate').value) || 0; // Annual rate in percentage
    const termMonths = parseInt(document.getElementById('simTerm').value) || 1;
    const frequency = document.getElementById('simFrequency').value;

    if (principal <= 0 || monthlyRate < 0) {
        document.getElementById('simulatorResults').style.display = 'none';
        document.getElementById('simulatorPlaceholder').style.display = 'block';
        return;
    }

    // Calculate number of payments based on frequency (SAME AS PaymentScheduleService)
    const numPayments = frequency === 'weekly' ? termMonths * 4 :    // 4 weeks per month
                        frequency === 'biweekly' ? termMonths * 2 :  // 2 payments per month
                        termMonths;                                   // 1 payment per month
    
    // SIMPLE INTEREST FORMULA: Principal × Rate × Time
    const rateDecimal = monthlyRate / 100;
    const totalInterest = principal * rateDecimal * termMonths;
    
    // Total amount to pay
    const totalPaid = principal + totalInterest;
    
    // Equal payment amount (flat rate - divide total by number of payments)
    const payment = totalPaid / numPayments;
    
    // Interest per payment (equal distribution)
    const interestPerPayment = totalInterest / numPayments;
    
    // Principal per payment (equal distribution)
    const principalPerPayment = principal / numPayments;

    // Update summary
    document.getElementById('simTotalPay').textContent = 'Q' + totalPaid.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('simTotalInterest').textContent = 'Q' + totalInterest.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('simPayment').textContent = 'Q' + payment.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('simNumPayments').textContent = numPayments;

    // Generate payment schedule (SAME AS PaymentScheduleService)
    let scheduleHTML = '';
    
    for (let i = 1; i <= Math.min(numPayments, 10); i++) { // Show first 10 payments
        scheduleHTML += `
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 0.5rem;">${i}</td>
                <td style="padding: 0.5rem; text-align: right; font-weight: 600;">Q${payment.toFixed(2)}</td>
                <td style="padding: 0.5rem; text-align: right;">Q${principalPerPayment.toFixed(2)}</td>
                <td style="padding: 0.5rem; text-align: right; color: #f59e0b;">Q${interestPerPayment.toFixed(2)}</td>
            </tr>
        `;
    }
    
    if (numPayments > 10) {
        scheduleHTML += `
            <tr>
                <td colspan="4" style="padding: 0.5rem; text-align: center; color: #9ca3af; font-style: italic;">... y ${numPayments - 10} cuotas más</td>
            </tr>
        `;
    }

    document.getElementById('simSchedule').innerHTML = scheduleHTML;
    document.getElementById('simulatorResults').style.display = 'block';
    document.getElementById('simulatorPlaceholder').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('simulatorModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        hideSimulatorModal();
    }
});
</script>
@endsection
