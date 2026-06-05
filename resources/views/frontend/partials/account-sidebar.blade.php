  <div class="sidebar-account-wrap sidebar-content-wrap sticky-top d-lg-block d-none">
      <div class="my-account-nav">
          <a href="{{ route('account.account-page') }}" class="link-account active">
              <i class="icon icon-HouseLine"></i>
              <span class="text h6 fw-medium">Dashboard</span>
          </a>
          <a href="{{ route('account.account-orders') }}" class="link-account">
              <i class="icon icon-Package"></i>
              <span class="text h6 fw-medium">Your Orders</span>
          </a>
          <form action="{{ route('logout') }}" method="POST">
              @csrf

              <button type="submit" class="link-account border-0 bg-transparent w-100 text-start">
                  <i class="icon icon-SignOut"></i>
                  <span class="text h6 fw-medium">Logout</span>
              </button>
          </form>
      </div>
  </div>
