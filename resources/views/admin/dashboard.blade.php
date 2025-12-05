@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>Admin Dashboard</h1>
    <p>Welcome back, {{ auth()->user()->name }}!</p>
</div>

<div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Total Users Card -->
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Users</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\User::count() }}</p>
    </div>

    <!-- Active Users Card -->
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Active Users</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\User::where('is_active', true)->count() }}</p>
    </div>

    <!-- Admins Card -->
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Admin Users</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\User::whereIn('role', ['super_admin', 'admin'])->count() }}</p>
    </div>

    <!-- Loan Officers Card -->
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Loan Officers</h3>
        <p style="font-size: 2.5rem; font-weight: 700;">{{ \App\Models\User::where('role', 'loan_officer')->count() }}</p>
    </div>
</div>

<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Recent Users</h2>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\User::orderBy('created_at', 'desc')->limit(5)->get() as $user)
                <tr>
                    <td style="font-weight: 600;">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-primary">{{ $user->role_name }}</span>
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </td>
                    <td style="color: #6b7280; font-size: 0.875rem;">{{ $user->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #9ca3af;">No users found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-primary">View All Users</a>
    </div>
</div>
@endsection
