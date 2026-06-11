
<div class="topbar shadow-sm">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <!-- Left -->
        <div>

            <h4 class="fw-bold mb-1">

                Admin Dashboard

            </h4>

            <small class="text-muted">

                Welcome back,
                {{ auth()->user()->name }}

            </small>

        </div>


        <!-- Right -->
        <div class="d-flex align-items-center gap-3">

            <!-- Search -->
            <div class="search-box d-none d-md-flex">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    placeholder="Search here...">
            </div>


            <!-- Notification -->
            <button
                class="icon-btn">

                <i class="bi bi-bell"></i>

            </button>


            <!-- Profile -->
            <div class="admin-profile">

                <div class="profile-avatar">

                    {{ strtoupper(
                        substr(
                            auth()->user()->name,
                            0,
                            1
                        )
                    ) }}

                </div>

                <div class="d-none d-md-block">

                    <h6 class="mb-0 fw-semibold">

                        {{ auth()->user()->name }}

                    </h6>

                    <small class="text-muted">

                        Administrator

                    </small>

                </div>

            </div>


            <!-- Logout -->
            <form
                action="{{ route('logout') }}"
                method="POST">

                @csrf

                <button
                    type="submit"
                    class="logout-btn">

                    <i class="bi bi-box-arrow-right me-1"></i>

                    Logout

                </button>

            </form>

        </div>

    </div>

</div>

