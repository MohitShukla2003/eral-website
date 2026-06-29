<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="#">ERAL Admin</a>

    <div class="ms-auto">

        <span class="text-white me-3">
            {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="btn btn-danger btn-sm">
                Logout
            </button>

        </form>

    </div>
</nav>