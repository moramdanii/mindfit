@extends('admin.layout.default')

@section('title', 'Admin Dashboard - MindFit')

@section('content')
<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-widget">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2>{{ \App\Models\User::count() }}</h2>
                <p>Registered users</p>
                <div class="progress">
                    <div class="progress-bar bg-info progress-bar-striped" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-widget">
            <div class="card-body">
                <h5 class="card-title">Zodiacs</h5>
                <h2>{{ \App\Models\Zodiac::count() }}</h2>
                <p>Total zodiac signs</p>
                <div class="progress">
                    <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-widget">
            <div class="card-body">
                <h5 class="card-title">Active Users</h5>
                <h2>{{ \App\Models\User::whereNotNull('email_verified_at')->count() }}</h2>
                <p>Verified users</p>
                <div class="progress">
                    <div class="progress-bar bg-danger progress-bar-striped" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-widget">
            <div class="card-body">
                <h5 class="card-title">Admins</h5>
                <h2>{{ \App\Models\User::where('role', 'admin')->count() }}</h2>
                <p>Admin users</p>
                <div class="progress">
                    <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12 col-xl-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">User Registration Statistics</h5>
                <p class="text-muted">Total registered users per month</p>
                <div id="userStatsChart"></div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-xl-4">
        <div class="card stat-widget">
            <div class="card-body">
                <h5 class="card-title">Recent Activity</h5>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-primary text-primary">
                                <i data-feather="user-plus"></i>
                            </div>
                            <div class="tr-text">
                                <h4>New user registered</h4>
                                <p>Today</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-info text-info">
                                <i data-feather="star"></i>
                            </div>
                            <div class="tr-text">
                                <h4>Zodiac data updated</h4>
                                <p>Yesterday</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-danger text-danger">
                                <i data-feather="settings"></i>
                            </div>
                            <div class="tr-text">
                                <h4>System maintenance</h4>
                                <p>2 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-warning text-warning">
                                <i data-feather="database"></i>
                            </div>
                            <div class="tr-text">
                                <h4>Database backup completed</h4>
                                <p>3 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-info text-info">
                                <i data-feather="check-circle"></i>
                            </div>
                            <div class="tr-text">
                                <h4>All systems operational</h4>
                                <p>1 week ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-lg-8">
        <div class="card table-widget">
            <div class="card-body">
                <h5 class="card-title">Recent Users</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Zodiac</th>
                                <th scope="col">Role</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\User::latest()->take(5)->get() as $user)
                            <tr>
                                <th scope="row">
                                    <img src="{{ asset('assets/dash/images/avatars/profile-image.png') }}" alt="">
                                    {{ $user->name }}
                                </th>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->zodiac->name ?? 'N/A' }}</td>
                                <td><span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-primary' }}">{{ ucfirst($user->role) }}</span></td>
                                <td>
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-lg-4">
        <div class="card stat-widget">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-primary text-primary">
                                <i data-feather="user-plus"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>Add New User</h4></a>
                                <p>Create new user account</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-info text-info">
                                <i data-feather="star"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>Manage Zodiacs</h4></a>
                                <p>Edit zodiac information</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-secondary">
                                <i data-feather="settings"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>System Settings</h4></a>
                                <p>Configure application</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-warning text-warning">
                                <i data-feather="database"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>Database Backup</h4></a>
                                <p>Backup all data</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="transactions-list">
                    <div class="tr-item">
                        <div class="tr-company-name">
                            <div class="tr-icon tr-card-icon tr-card-bg-danger text-danger">
                                <i data-feather="file-text"></i>
                            </div>
                            <div class="tr-text">
                                <a href="#"><h4>View Reports</h4></a>
                                <p>Analytics & Reports</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('assets/dash/js/pages/dashboard.js') }}"></script>
@endsection
