@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ __('messages.dashboard') }}</h1>
    <p>Bienvenido, {{ auth()->user()->name }}!</p>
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
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\PaymentSchedule::where('status', 'late')->count() }}</p>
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
@endsection
