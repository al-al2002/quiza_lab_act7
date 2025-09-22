{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FitClub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">FitClub</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mt-4">
        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Welcome Message --}}
        <h1 class="mb-4">Welcome back, {{ Auth::user()->name }}!</h1>

        <div class="row">
            {{-- Subscription Status --}}
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Subscription Status</h5>
                        @if (!empty($subscription))
                            <p><strong>Plan:</strong> {{ $subscription->plan_name }}</p>
                            <p><strong>Status:</strong> {{ ucfirst($subscription->status) }}</p>
                            <p><strong>Expires:</strong> {{ $subscription->expires_at->format('M d, Y') }}</p>
                        @else
                            <p>No active subscription.</p>
                            <a href="{{ url('/plans') }}" class="btn btn-primary">Choose a Plan</a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Quick Actions</h5>
                        <a href="{{ url('/programs') }}" class="btn btn-outline-primary btn-sm">Training Programs</a>
                        <a href="{{ url('/exercises') }}" class="btn btn-outline-primary btn-sm">Exercise Library</a>
                        <a href="{{ url('/profile') }}" class="btn btn-outline-secondary btn-sm">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
