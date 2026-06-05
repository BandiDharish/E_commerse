<div class="topbar d-flex justify-content-between align-items-center">

    <h4>
        Admin Dashboard
    </h4>

    <div class="d-flex align-items-center">

        <span class="me-3">
            Welcome {{ auth()->user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>

    </div>

</div>