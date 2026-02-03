<nav class="navbar navbar-expand-lg bg-light shadow-sm">
    <div class="container-fluid">
        <div class="dropdown ms-auto">
            <a class="navbar-brand dropdown-toggle text-dark" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
                Welcome!, {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                
                <!-- Profile link (optional) -->
                <!--
                <li>
                    <a class="dropdown-item text-dark" href="{{ route('profile.edit') }}">
                        Profile
                    </a>
                </li>
                -->

                <!-- Logout -->
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-dark">
                            Log Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
