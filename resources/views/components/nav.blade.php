<div class="navbar bg-base-200">
  <div class="navbar-start">
    <div class="dropdown">
      <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
        <svg aria-label="Menu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" /> </svg>
      </div>
      <ul
        tabindex="-1"
        class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
        <li><a href="/songs">Home</a></li>
        @can('create', \App\Models\Song::class)
            <li><a href="/songs/create">New Song</a></li>
            <li><a href="/songs/inactive">Restore Songs</a></li>
        @endcan
        @can('view-admin')
            <li><a href="/admin">Admin</a></li>
        @endcan
      </ul>
    </div>
    <a class="btn btn-primary btn-ghost text-xl">Light Music</a>
  </div>
  <div class="navbar-center hidden lg:flex">
    <ul class="menu menu-horizontal px-1">
        <li><a href="/songs">Home</a></li>
        @can('create', \App\Models\Song::class)
            <li><a href="/songs/create">New Song</a></li>
            <li><a href="/songs/inactive">Restore Songs</a></li>
        @endcan
        @can('view-admin')
            <li><a href="/admin">Admin</a></li>
        @endcan
    </ul>
  </div>
  <div class="navbar-end space-x-2">
    @auth
        <form action="/logout" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-primary btn-ghost">Log Out</button>
        </form>
    @else
        <a class="btn btn-primary" href="/register">Register</a>
        <a class="btn btn-secondary" href="/login">Log In</a>
    @endauth
  </div>
</div>
