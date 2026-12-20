<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">Volunteer Hub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('events*') ? 'active' : '' }}" href="{{ url('/events') }}">Events</a>
                </li>

                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/events*') ? 'active' : '' }}" href="{{ url('/admin/events') }}">Manage events</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/certificates*') ? 'active' : '' }}" href="{{ url('/admin/certificates') }}">Certificates</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('my/signups*') ? 'active' : '' }}" href="{{ url('/my/signups') }}">My signups</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('my/certificates*') ? 'active' : '' }}" href="{{ url('/my/certificates') }}">My certificates</a>
                        </li>
                    @endif
                @endauth

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('verify*') ? 'active' : '' }}" href="{{ url('/verify') }}">Verify certificate</a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                @auth
                    <li class="nav-item">
                        <span class="navbar-text me-lg-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm ms-lg-2" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>