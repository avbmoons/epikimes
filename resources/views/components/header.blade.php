<header>
  <div class="header-block" id="headerBlock">
    <div class="header-left">
      @if (isset($headerElements['title_site']) && $headerElements['title_site']->is_visible)      
        <a href="{{ route('home') }}" class="site-title" id="titleSite" style="color: {{{ $headerElements['title_site']->color ?? '#000000' }}}" onmouseover="this.style.color='#c0271e';" onmouseout="this.style.color='#5A0402';">{{ $headerElements['title_site']->title }}</a>
      @endif      
    </div>
    <div class="header-center">
      <div class="menu-block">
        <a href="{{ route('home') }}" class="menu-item">{{ __('home')}}</a>
        <a href="{{ route('catalog') }}" class="menu-item">{{ __('catalog')}}</a>
        <a href="{{ route('about') }}" class="menu-item last">{{ __('about')}}</a>
      </div>
      <div class="menu-mini-block">
        <button class="menu-mini-btn" type="button" onclick="menuMiniOpen();">
          <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.5 10.5H28.5M7.5 18H28.5M7.5 25.5H28.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#453B3A"/>
          </svg>
        </button>
        <div class="menu-mini" id="menuMini">
          <div class="menu-mini-close">
            <button class="close-btn" onclick="menuMiniClose();">&#10006;</button>
          </div>
          <a href="{{ route('lang.switch', 'en') }}" class="menu-mini-item {{ app()->getLocale() === 'en' ? 'active font-bold' : '' }}">EN</a>
          <a href="{{ route('lang.switch', 'ru') }}" class="menu-mini-item {{ app()->getLocale() === 'ru' ? 'active font-bold' : '' }}" >RU</a>
          <a href="{{ route('home') }}" class="menu-mini-item">{{ __('home')}}</a>
          <a href="{{ route('catalog') }}" class="menu-mini-item">{{ __('catalog')}}</a>
          <a href="{{ route('about') }}" class="menu-mini-item">{{ __('about')}}</a>
          <a @if (Auth::check()) href="{{ route('mail.create') }}" @else onclick="alert('{{('Please, log in or register for mailing!')}}')" @endif class="menu-mini-item">{{ ___('send message')}}</a>
          @unless (Auth::check())
            <a href="{{ route('login') }}" class="menu-mini-item">{{ __('enter or register')}}</a>
          @endunless
          @if (Auth::check())
            <form action="{{ route('logout') }}" method="POST" id="logout-form-mini" class="menu-mini-item">
              @csrf
              <a href="#" onclick="event.preventDefalt(); document.getElementById('logout-form-mini').submit();" class="menu-mini-item">{{ __('exit') }}</a>
            </form>
            <div class="auth-user-mini-name">{{ auth()->user()->name }}</div>
          @endif
          @if (Auth::check() && Auth::user()->isAdmin())
          <a href="{{ route('admin.index') }}" class="menu-mini-item">{{ __('admin panel') }}</a>
          @endif
        </div>
      </div>
    </div>
    <div class="header-right">
      <div class="service-block">
        <div class="service-item" name="locale" style="width: fit-content;">
          <div class="service-item-block">
            <a href="{{ route('lang.switch', 'en') }}" class="service-item-link {{ app()->getLocale() === 'en' ? 'active font-bold' : '' }}" title="English">EN</a> 
            {{-- <span class="link-separator">&nbsp;|&nbsp;</span>  --}}
            <span class="link-separator">|</span>                      
            <a href="{{ route('lang.switch', 'ru') }}" class="service-item-link {{ app()->getLocale() === 'ru' ? 'active font-bold' : '' }}" title="Русский">RU</a>
          </div>
        </div>
        <div class="service-item" name="mail-to">
          <a 
            {{-- href="{{ route('mail.create') }}" --}}
          @if (Auth::check())
            href="{{ route('mail.create') }}"  
          @else
            onclick="alert('{{ __('Please, log in or register for mailing!')}}')"  
          @endif 
          title="{{ __('Mail to author')}}"
          >
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.39797 5.14288C6.11924 5.14288 4.89289 5.65085 3.9887 6.55505C3.08451 7.45924 2.57654 8.68559 2.57654 9.96431V24.75C2.57654 26.0287 3.08451 27.2551 3.9887 28.1593C4.89289 29.0635 6.11924 29.5715 7.39797 29.5715H28.6071C29.8858 29.5715 31.1122 29.0635 32.0164 28.1593C32.9206 27.2551 33.4285 26.0287 33.4285 24.75V9.96431C33.4285 8.68559 32.9206 7.45924 32.0164 6.55505C31.1122 5.65085 29.8858 5.14288 28.6071 5.14288H7.39797ZM4.50511 9.96431C4.50511 9.19708 4.80989 8.46127 5.35241 7.91875C5.89492 7.37624 6.63073 7.07145 7.39797 7.07145H28.6071C29.3743 7.07145 30.1102 7.37624 30.6527 7.91875C31.1952 8.46127 31.5 9.19708 31.5 9.96431V10.9659L18 17.8805L4.50511 10.9685V9.96431ZM4.50511 13.1362L17.5603 19.8219C17.6963 19.8916 17.8471 19.928 18 19.928C18.1529 19.928 18.3036 19.8916 18.4397 19.8219L31.5 13.1336V24.7513C31.5 25.5185 31.1952 26.2544 30.6527 26.7969C30.1102 27.3394 29.3743 27.6442 28.6071 27.6442H7.39925C6.63202 27.6442 5.89621 27.3394 5.35369 26.7969C4.81118 26.2544 4.5064 25.5185 4.5064 24.7513L4.50511 13.1362Z" fill="#453B3A"/>
            </svg>
          </a>
        </div>
        <div class="service-item" name="log-in">
          @unless (Auth::check())          
          <a href="{{ route('login') }}" title="{{ __('Enter or register')}}">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.75001 11.25C9.75001 15.8025 13.4475 19.5 18 19.5C22.5525 19.5 26.25 15.8025 26.25 11.25C26.25 6.6975 22.5525 3 18 3C15.8123 3.00119 13.7146 3.87077 12.1677 5.41769C10.6208 6.9646 9.7512 9.06233 9.75001 11.25ZM12 11.25C12 7.9425 14.6925 5.25 18 5.25C21.3075 5.25 24 7.9425 24 11.25C24 14.5575 21.3075 17.25 18 17.25C14.6925 17.25 12 14.5575 12 11.25ZM27.855 27.615L29.3775 33.2925L31.5525 32.7075L30.03 27.03C29.6215 25.516 28.7259 24.1785 27.4815 23.2242C26.2371 22.2699 24.7132 21.7519 23.145 21.75H12.855C11.2862 21.7493 9.76102 22.2665 8.51614 23.2211C7.27125 24.1758 6.37625 25.5147 5.97001 27.03L4.44751 32.7075L6.62251 33.2925L8.14501 27.615C8.42249 26.5779 9.03455 25.6614 9.88619 25.0078C10.7378 24.3541 11.7814 23.9999 12.855 24H23.145C25.35 24 27.285 25.485 27.855 27.615Z" fill="#453B3A"/>
            </svg>                  
          </a>
          @endunless
          @if (Auth::check())
          <form action="{{ route('logout') }}" method="POST" id="logout-form">
            @csrf
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" title="{{ __('Exit') }}">
              <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M25.5 10.5C25.5 12.4891 24.7098 14.3968 23.3033 15.8033C21.8968 17.2098 19.9891 18 18 18C16.0109 18 14.1032 17.2098 12.6967 15.8033C11.2902 14.3968 10.5 12.4891 10.5 10.5C10.5 8.51088 11.2902 6.60322 12.6967 5.1967C14.1032 3.79018 16.0109 3 18 3C19.9891 3 21.8968 3.79018 23.3033 5.1967C24.7098 6.60322 25.5 8.51088 25.5 10.5ZM30.12 25.29L31.29 29.124C31.4269 29.5724 31.4568 30.0466 31.3773 30.5086C31.2978 30.9706 31.1112 31.4076 30.8323 31.7844C30.5535 32.1613 30.1902 32.4675 29.7716 32.6786C29.353 32.8897 28.8908 32.9998 28.422 33H7.56299C7.09406 33 6.63165 32.8901 6.21287 32.6792C5.7941 32.4682 5.43061 32.1619 5.15159 31.785C4.87257 31.4081 4.68579 30.9711 4.60623 30.509C4.52668 30.0468 4.55656 29.5725 4.69349 29.124L5.86349 25.29C6.30491 23.8271 7.20731 22.546 8.43614 21.6378C9.66498 20.7295 11.1544 20.2427 12.6825 20.25H23.3025C26.46 20.25 29.1975 22.275 30.12 25.29Z" fill="#453B3A"/>
              </svg>
            </a>
            {{-- <p class="auth-user-name">{{ auth()->user()->name }}</p> --}}
          </form>
          <div class="auth-user-name">{{ auth()->user()->name }}</div>              
          @endif
        </div>
        
        @if (Auth::check() && Auth::user()->isAdmin())
          <div class="service-item last">  
            <a href="{{ route('admin.index') }}" title="{{ __('Admin panel') }}">
              <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M30.375 18.855V17.1338L32.535 15.2438C32.9332 14.8928 33.1945 14.4124 33.2727 13.8875C33.3509 13.3625 33.2411 12.8268 32.9625 12.375L30.3075 7.87503C30.1103 7.53333 29.8266 7.24951 29.485 7.05205C29.1434 6.85459 28.7559 6.75043 28.3613 6.75003C28.1168 6.74816 27.8736 6.78616 27.6413 6.86253L24.9075 7.78503C24.4362 7.47037 23.9438 7.18845 23.4338 6.94128L22.86 4.10628C22.7572 3.58834 22.4754 3.12308 22.0641 2.79195C21.6527 2.46081 21.138 2.28491 20.61 2.29503H15.345C14.8171 2.28491 14.3024 2.46081 13.891 2.79195C13.4797 3.12308 13.1979 3.58834 13.095 4.10628L12.5213 6.94128C12.0082 7.18951 11.5122 7.47138 11.0363 7.78503L8.35879 6.81753C8.124 6.75636 7.88086 6.73356 7.63879 6.75003C7.24422 6.75043 6.8567 6.85459 6.5151 7.05205C6.17349 7.24951 5.88982 7.53333 5.69254 7.87503L3.03754 12.375C2.77495 12.8261 2.67737 13.3545 2.76152 13.8697C2.84567 14.3848 3.1063 14.8547 3.49879 15.1988L5.62504 17.145V18.8663L3.49879 20.7563C3.09522 21.1028 2.82745 21.5811 2.74301 22.1062C2.65857 22.6314 2.76292 23.1695 3.03754 23.625L5.69254 28.125C5.88982 28.4667 6.17349 28.7506 6.5151 28.948C6.8567 29.1455 7.24422 29.2496 7.63879 29.25C7.88331 29.2519 8.1265 29.2139 8.35879 29.1375L11.0925 28.215C11.5639 28.5297 12.0563 28.8116 12.5663 29.0588L13.14 31.8938C13.2429 32.4117 13.5247 32.877 13.936 33.2081C14.3474 33.5392 14.8621 33.7151 15.39 33.705H20.7C21.228 33.7151 21.7427 33.5392 22.1541 33.2081C22.5654 32.877 22.8472 32.4117 22.95 31.8938L23.5238 29.0588C24.0368 28.8105 24.5329 28.5287 25.0088 28.215L27.7313 29.1375C27.9636 29.2139 28.2068 29.2519 28.4513 29.25C28.8459 29.2496 29.2334 29.1455 29.575 28.948C29.9166 28.7506 30.2003 28.4667 30.3975 28.125L32.9625 23.625C33.2251 23.1739 33.3227 22.6455 33.2386 22.1304C33.1544 21.6153 32.8938 21.1454 32.5013 20.8013L30.375 18.855ZM28.3613 27L24.5025 25.695C23.5987 26.4594 22.5665 27.0574 21.4538 27.4613L20.655 31.5H15.345L14.5463 27.5063C13.4424 27.091 12.4157 26.494 11.5088 25.74L7.63879 27L4.98379 22.5L8.04379 19.8C7.83577 18.6355 7.83577 17.4433 8.04379 16.2788L4.98379 13.5L7.63879 9.00003L11.4975 10.305C12.4014 9.54069 13.4336 8.94269 14.5463 8.53878L15.345 4.50003H20.655L21.4538 8.49378C22.5577 8.90903 23.5844 9.50601 24.4913 10.26L28.3613 9.00003L31.0163 13.5L27.9563 16.2C28.1643 17.3646 28.1643 18.5567 27.9563 19.7213L31.0163 22.5L28.3613 27Z" fill="#453B3A"/>
                <path d="M18 24.75C16.665 24.75 15.3599 24.3541 14.2499 23.6124C13.1399 22.8707 12.2747 21.8165 11.7638 20.5831C11.2529 19.3497 11.1193 17.9925 11.3797 16.6831C11.6402 15.3738 12.283 14.171 13.227 13.227C14.171 12.283 15.3738 11.6402 16.6831 11.3797C17.9925 11.1193 19.3497 11.2529 20.5831 11.7638C21.8165 12.2747 22.8707 13.1399 23.6124 14.2499C24.3541 15.3599 24.75 16.665 24.75 18C24.759 18.8889 24.5906 19.7707 24.2546 20.5938C23.9186 21.4168 23.4217 22.1645 22.7931 22.7931C22.1645 23.4217 21.4168 23.9186 20.5938 24.2546C19.7707 24.5906 18.8889 24.759 18 24.75ZM18 13.5C17.4053 13.4861 16.8139 13.5931 16.2617 13.8143C15.7094 14.0356 15.2078 14.3665 14.7872 14.7872C14.3665 15.2078 14.0356 15.7094 13.8143 16.2617C13.5931 16.8139 13.4861 17.4053 13.5 18C13.4861 18.5947 13.5931 19.1861 13.8143 19.7383C14.0356 20.2906 14.3665 20.7922 14.7872 21.2128C15.2078 21.6335 15.7094 21.9644 16.2617 22.1857C16.8139 22.4069 17.4053 22.5139 18 22.5C18.5947 22.5139 19.1861 22.4069 19.7383 22.1857C20.2906 21.9644 20.7922 21.6335 21.2128 21.2128C21.6335 20.7922 21.9644 20.2906 22.1857 19.7383C22.4069 19.1861 22.5139 18.5947 22.5 18C22.5139 17.4053 22.4069 16.8139 22.1857 16.2617C21.9644 15.7094 21.6335 15.2078 21.2128 14.7872C20.7922 14.3665 20.2906 14.0356 19.7383 13.8143C19.1861 13.5931 18.5947 13.4861 18 13.5Z" fill="#453B3A"/>
              </svg>
            </a>
          </div>                  
        @endif
        
      </div>
    </div>
  </div>
</header>

@push('js')
  <script>
    const menuMini = document.getElementById('menuMini');

    function menuMiniOpen() {
      menuMini.style.display = "flex";
    }

    function menuMiniClose() {
      menuMini.style.display = "none";
    }

  </script>
    
@endpush
