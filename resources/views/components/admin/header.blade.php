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