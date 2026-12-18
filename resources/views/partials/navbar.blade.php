<nav class="navbar navbar-expand-lg navbar-light bg-light mb-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Portofolio Saya</a>
        <div class="navbar-nav align-items-center w-100">
            <a class="nav-link" href="{{ route('home') }}">Home</a>
            <a class="nav-link" href="{{ route('about') }}">About</a>
            <a class="nav-link" href="{{ route('education') }}">Education</a>
            <a class="nav-link" href="{{ route('projects') }}">Projects</a>
            <a class="nav-link" href="{{ route('contact') }}">Contact</a>

            @auth
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('admin.projects.index') }}">Kelola Project</a>
                <a class="nav-link" href="{{ route('skills.index') }}">Skills</a>
                <a class="nav-link" href="{{ route('admin.categories.index') }}">Kategori</a>
                @php $unreadNav = \App\Models\Contact::where('is_read', false)->count(); @endphp
                <a class="nav-link" href="{{ route('admin.contacts.index') }}">
                    Messages
                    @if ($unreadNav > 0)
                        <span class="badge bg-danger">{{ $unreadNav }}</span>
                    @endif
                </a>
            @endauth

            <div class="ms-auto d-flex align-items-center gap-2">
                @auth
                    <a class="nav-link" href="{{ route('profile.saya') }}">Halo, {{ Auth::user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-primary" href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>