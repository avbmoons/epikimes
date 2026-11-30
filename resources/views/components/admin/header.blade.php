<header-admin>
  <div class="header-block-admin" id="headerBlockAdmin">
    <div class="header-left-admin">
      @if (isset($headerElements['title_site']) && $headerElements['title_site']->is_visible)
        <a href="{{ route('admin.index') }}" class="site-title-admin">{{ $headerElements['title_site']->title }}. Admin
        </a>
      @endif
    </div>
    <div class="header-center-admin">
      <div class="menu-block">
        <a href="{{ route('home') }}" class="menu-item-admin">{{ ___('home')}}</a>
        <a href="{{ route('catalog') }}" class="menu-item-admin">{{ ___('catalog')}}</a>
        <a href="{{ route('about') }}" class="menu-item-admin last">{{ ___('about')}}</a>
      </div>
      <div class="menu-mini-block-admin">
        <button class="menu-mini-btn-admin" type="button" onclick="menuMiniAdminOpen();">
          <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.5 10.5H28.5M7.5 18H28.5M7.5 25.5H28.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#453B3A"/>
          </svg>
        </button>
        <div class="menu-mini-admin" id="menuMiniAdmin">
          <div class="menu-mini-close-admin">
            <button class="close-btn-admin" onclick="menuMiniAdminClose();">&#10006;</button>
          </div>
          <div class="menu-mini-box-admin">
            <div class="menu-mini-sidebar-admin">
              {{-- <a href="#" class="menu-mini-sidebar-item">START</a> --}}
              <a href="{{ route('admin.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.index')) active @endif" >{{ ___('Start')}}</a>
              <a href="{{ route('admin.categories.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.categories.index')) active @endif">{{ ___('Categories')}}</a>
              <a href="{{ route('admin.colors.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.colors.index')) active @endif">{{ ___('Colors')}}</a>
              <a href="{{ route('admin.catalog.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.catalog.index')) active @endif">{{ ___('Catalog')}}</a>
              <a href="{{ route('admin.elements.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.elements.index')) active @endif">{{ ___('Page elements')}}</a>
              <a href="{{ route('admin.images-cleaner.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.images-cleaner.index')) active @endif">{{ ___('Images cleaner')}}</a>
              <a href="{{ route('admin.users.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.users.index')) active @endif">{{ ___('Users')}}</a>
              <a href="{{ route('admin.mails.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.mails.index')) active @endif">{{ ___('Mails')}}</a>
              <a href="{{ route('admin.notifications.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.notifications.index')) active @endif">{{ ___('Notifications')}}</a>
              <a href="{{ route('admin.guides.index') }}" class="menu-mini-sidebar-item @if(request()->routeIs('admin.guides.index')) active @endif">{{ ___('Guides')}}</a>
            </div>
            <div class="menu-mini-menu-admin">
              <a href="{{ route('lang.switch', 'en') }}" class="menu-mini-item-admin {{ app()->getLocale() === 'en' ? 'active font-bold' : '' }}" title="English">EN</a>
              <a href="{{ route('lang.switch', 'ru') }}" class="menu-mini-item-admin {{ app()->getLocale() === 'ru' ? 'active font-bold' : '' }}" title="Русский">RU</a>
              {{-- <a href="#" class="menu-mini-item-admin">home</a> --}}
              <a href="{{ route('home') }}" class="menu-mini-item-admin">{{ ___('home')}}</a>
              <a href="{{ route('catalog') }}" class="menu-mini-item-admin">{{ ___('catalog')}}</a>
              <a href="{{ route('about') }}" class="menu-mini-item-admin last">{{ ___('about')}}</a>
              <form action="{{ route('logout') }}" method="POST" id="logout-form" class="menu-mini-item-admin">
                @csrf
                <a href="#" class="menu-mini-item-admin link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ ___('Sign out')}}</a>
                <p class="auth-user-mini-name-admin">{{ auth()->user()->name }}</p>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
    <div class="header-right">
      <div class="service-block">
        <div class="service-item-admin" name="locale" style="width: fit-content;">
          <div class="service-item-block">
            <a href="{{ route('lang.switch', 'en') }}" class="service-item-link {{ app()->getLocale() === 'en' ? 'active font-bold' : '' }}" title="English">EN</a> 
            <span class="link-separator">&nbsp;|&nbsp;</span>                       
            <a href="{{ route('lang.switch', 'ru') }}" class="service-item-link {{ app()->getLocale() === 'ru' ? 'active font-bold' : '' }}" title="Русский">RU</a>
          </div>
        </div>
        <div class="service-item-admin">
          <form action="{{ route('logout') }}" method="POST" id="logout-form">
            @csrf
            <a href="#" class="sign-out-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ ___('Sign out')}}</a>
            <p class="auth-user-name">{{ auth()->user()->name }}</p>
          </form>          
        </div>
      </div>
    </div>
  </div>
</header-admin>

@push('js')
  <script>
    const menuMiniAdmin = document.getElementById('menuMiniAdmin');

    function menuMiniAdminOpen() {
      menuMiniAdmin.style.display = "flex";
    }

    function menuMiniAdminClose() {
      menuMiniAdmin.style.display = "none";
    }

  </script>
    
@endpush
