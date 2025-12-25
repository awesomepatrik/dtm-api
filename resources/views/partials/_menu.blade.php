<ul class="navbar-nav ml-auto">
    <li class="nav-item">
        <a class="nav-link {{ (Request::segment(1) == 'home' || (Request::segment(1) == '')) ? 'active' : '' }}" href="{{ route('home') }}">
            Home
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ (Request::segment(1) == 'clients') ? 'active' : '' }}" href="{{ route('clients.index') }}">
            Clients
        </a>
    </li>
    <li>
        <a class="nav-link {{ (Request::segment(1) == 'templates') ? 'active' : '' }}" href="{{ route('templates.index') }}">
            Templates
        </a>
    </li>
    <li>
        <a class="nav-link {{ (Request::segment(1) == 'items') ? 'active' : '' }}" href="{{ route('items.index') }}">
            Items
        </a>
    </li>

    <li>
        <a class="nav-link {{ (Request::segment(1) == 'synonyms') ? 'active' : '' }}" href="{{ route('synonyms.index') }}">
            Synonyms
        </a>
    </li>
</ul>
