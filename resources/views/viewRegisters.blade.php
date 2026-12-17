<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('css/users.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container py-4 py-md-5">
        <div class="top-bar d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div class="d-flex align-items-center gap-3">
                <span class="avatar">{{ mb_strtoupper(mb_substr(Auth::guard('register')->user()->name, 0, 1)) }}</span>
                <div>
                    <small class="welcome-text d-block">Welcome back</small>
                    <span class="user-name fw-bold">{{ Auth::guard('register')->user()->name }}</span>
                </div>
            </div>

            <a href="{{ route('logout') }}" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
        <div class="users-card card border-0">
            <div class="card-head d-flex align-items-center justify-content-between flex-wrap gap-2 text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-people-fill"></i>
                    <h2 class="fw-bold mb-0">Registered Users</h2>
                </div>
                <span class="count-badge badge rounded-pill fs-6 px-3 py-2"><i class="bi bi-people"></i>
                    {{ count($users) }} Total</span>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th><i class=""></i># ID</th>
                            <th><i class="bi bi-person"></i>Name</th>
                            <th><i class="bi bi-telephone"></i>Phone</th>
                            <th><i class="bi bi-envelope"></i>Email</th>
                            <th><i class="bi bi-globe"></i>Country</th>
                            <th><i class="bi bi-map"></i>State</th>
                            <th><i class="bi bi-pin-map"></i>District</th>
                            <th><i class="bi bi-house-door"></i>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td><span class="id-badge badge">{{ $user->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-semibold">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-nowrap"><i class="bi bi-telephone-fill cell-icon"></i> {{ $user->phone }}
                                </td>
                                <td><i class="bi bi-envelope-fill cell-icon"></i> {{ $user->email }}</td>
                                <td><span class="place-pill"><i class="bi bi-globe-asia-australia"></i>
                                        {{ $user->country->country_name ?? 'N/A' }}</span></td>
                                <td><span class="place-pill"><i class="bi bi-map-fill"></i>
                                        {{ $user->state->state_name ?? 'N/A' }}</span></td>
                                <td><span class="place-pill"><i class="bi bi-pin-map-fill"></i>
                                        {{ $user->district->district_name ?? 'N/A' }}</span></td>
                                <td><i class="bi bi-geo-alt-fill cell-icon"></i> {{ $user->address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No users found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>

</html>