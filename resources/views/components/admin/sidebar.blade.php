<div class="sidebar">
  <div class="sidebar-menu-block">
    <div class="sidebar-menu-box" id="menuStart">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 20V4" stroke="#295173" stroke-width="2.8" />
        <path d="M17 20L17 13" stroke="#295173" stroke-width="2.8"/>
        <path d="M7 20L7 9" stroke="#295173" stroke-width="2.8" />
      </svg>
      <a href="{{ route('admin.index') }}" class="btn-menu-item @if(request()->routeIs('admin.index')) active @endif" >{{ ___('Start')}}</a>
    </div>
    <div class="sidebar-menu-box" id="menuCategories">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M3 4V18C3 18.5304 3.21071 19.0391 3.58579 19.4142C3.96086 19.7893 4.46957 20 5 20H19C19.5304 20 20.0391 19.7893 20.4142 19.4142C20.7893 19.0391 21 18.5304 21 18V8H17" stroke="#295173" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M3 4H17V18C17 18.5304 17.2107 19.0391 17.5858 19.4142C17.9609 19.7893 18.4696 20 19 20M13 8H7M13 12H9" stroke="#295173" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <a href="{{ route('admin.categories.index') }}" class="btn-menu-item @if(request()->routeIs('admin.categories.index')) active @endif">{{ ___('Categories')}}</a>
    </div>
    <div class="sidebar-menu-box" id="menuColors">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2.75C6.89321 2.75 2.75 6.90121 2.75 12.0261C2.75 16.7885 6.32861 20.7112 10.9326 21.2412C11.395 21.2944 11.89 21.1004 12.2858 20.7036C12.6473 20.3412 12.6473 19.7528 12.2858 19.3904C11.9739 19.0776 11.6611 18.6609 11.4899 18.1872C11.3146 17.702 11.2713 17.0933 11.627 16.5276C11.9499 16.014 12.4341 15.739 12.9421 15.6053C13.4313 15.4766 13.9734 15.4693 14.494 15.5009C14.978 15.5303 15.4991 15.5978 16.0045 15.6633C16.0471 15.6689 16.0896 15.6744 16.132 15.6798C16.6889 15.7517 17.2328 15.8188 17.7581 15.8439C18.8324 15.8954 19.6599 15.76 20.2254 15.2976C20.7667 14.8552 21.25 13.9568 21.25 12.0261C21.25 6.90121 17.1068 2.75 12 2.75ZM1.25 12.0261C1.25 6.07647 6.0611 1.25 12 1.25C17.9389 1.25 22.75 6.07647 22.75 12.0261C22.75 14.1713 22.2132 15.6101 21.1748 16.459C20.1608 17.2879 18.8495 17.398 17.6863 17.3422C17.0929 17.3138 16.4934 17.239 15.9399 17.1675C15.901 17.1625 15.8625 17.1575 15.8241 17.1525C15.3046 17.0853 14.8335 17.0243 14.4032 16.9982C13.937 16.9699 13.5828 16.9878 13.3239 17.0559C13.0837 17.1191 12.968 17.2127 12.8968 17.326C12.858 17.3877 12.8307 17.4837 12.9007 17.6775C12.9749 17.8829 13.1368 18.1195 13.3478 18.3311C14.2933 19.279 14.2933 20.815 13.3478 21.7629C12.6976 22.4148 11.7682 22.8473 10.761 22.7314C5.40565 22.1148 1.25 17.5562 1.25 12.0261ZM9.585 6.24977C9.17079 6.24977 8.835 6.58556 8.835 6.99977C8.835 7.41399 9.17079 7.74977 9.585 7.74977C9.99922 7.74977 10.335 7.41399 10.335 6.99977C10.335 6.58556 9.99922 6.24977 9.585 6.24977ZM7.335 6.99977C7.335 5.75713 8.34236 4.74977 9.585 4.74977C10.8276 4.74977 11.835 5.75713 11.835 6.99977C11.835 8.24241 10.8276 9.24977 9.585 9.24977C8.34236 9.24977 7.335 8.24241 7.335 6.99977ZM14.5 6.25C14.0858 6.25 13.75 6.58579 13.75 7C13.75 7.41421 14.0858 7.75 14.5 7.75C14.9142 7.75 15.25 7.41421 15.25 7C15.25 6.58579 14.9142 6.25 14.5 6.25ZM12.25 7C12.25 5.75736 13.2574 4.75 14.5 4.75C15.7426 4.75 16.75 5.75736 16.75 7C16.75 8.24264 15.7426 9.25 14.5 9.25C13.2574 9.25 12.25 8.24264 12.25 7ZM6.5 10.75C6.08579 10.75 5.75 11.0858 5.75 11.5C5.75 11.9142 6.08579 12.25 6.5 12.25C6.91421 12.25 7.25 11.9142 7.25 11.5C7.25 11.0858 6.91421 10.75 6.5 10.75ZM4.25 11.5C4.25 10.2574 5.25736 9.25 6.5 9.25C7.74264 9.25 8.75 10.2574 8.75 11.5C8.75 12.7426 7.74264 13.75 6.5 13.75C5.25736 13.75 4.25 12.7426 4.25 11.5ZM17.5 10.75C17.0858 10.75 16.75 11.0858 16.75 11.5C16.75 11.9142 17.0858 12.25 17.5 12.25C17.9142 12.25 18.25 11.9142 18.25 11.5C18.25 11.0858 17.9142 10.75 17.5 10.75ZM15.25 11.5C15.25 10.2574 16.2574 9.25 17.5 9.25C18.7426 9.25 19.75 10.2574 19.75 11.5C19.75 12.7426 18.7426 13.75 17.5 13.75C16.2574 13.75 15.25 12.7426 15.25 11.5Z" fill-rule="evenodd" clip-rule="evenodd" fill="#295173"/>
      </svg>
      <a href="{{ route('admin.colors.index') }}" class="btn-menu-item @if(request()->routeIs('admin.colors.index')) active @endif">{{ ___('Colors')}}</a>
    </div> 
    <div class="sidebar-menu-box" id="menuCatalog">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M20 3H4C2.9 3 2 3.9 2 5V19C2 20.1 2.9 21 4 21H20C21.1 21 22 20.1 22 19V5C22 3.9 21.1 3 20 3ZM4 19V5H20V19H4Z" fill="#1B1357"/>
        <path d="M13 8.00004H18V10H13V8.00004ZM8.00004 8.59004L6.96004 7.54004L5.54004 8.96004L8.00004 11.41L11.46 7.96004L10.04 6.54004L8.00004 8.59004ZM13 14H18V16H13V14ZM8.00004 14.59L6.96004 13.54L5.54004 14.96L8.00004 17.41L11.46 13.96L10.04 12.54L8.00004 14.59Z" fill="#295173"/>
      </svg>
      <a href="{{ route('admin.catalog.index') }}" class="btn-menu-item @if(request()->routeIs('admin.catalog.index')) active @endif">{{ ___('Catalog')}}</a>
    </div>           
    <div class="sidebar-menu-box" id="menuPageElements">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M3 8.22222L11 2L19 8.22222V18C19 18.4715 18.8127 18.9237 18.4793 19.2571C18.1459 19.5905 17.6937 19.7778 17.2222 19.7778H4.77778C4.30628 19.7778 3.8541 19.5905 3.5207 19.2571C3.1873 18.9237 3 18.4715 3 18V8.22222Z" stroke="#295173" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M8.33331 19.7778V10.8889H13.6666V19.7778" stroke="#295173" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <a href="{{ route('admin.elements.index') }}" class="btn-menu-item @if(request()->routeIs('admin.elements.index')) active @endif">{{ ___('Page elements')}}</a>
    </div>
    <div class="sidebar-menu-box" id="menuImagesCleaner">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M22 6.74997V17.25C22 18.25 21.46 19.12 20.66 19.6L21.78 20.72L20.72 21.78L2.22 3.27997L3.28 2.21997L5.05999 3.99997H19.25C19.9789 4.00129 20.6776 4.29145 21.1931 4.80689C21.7085 5.32233 21.9987 6.02103 22 6.74997ZM20.5 6.74997C20.5 6.05997 19.94 5.49997 19.25 5.49997H6.55999L13.25 12.19L15.115 10.325C15.3508 10.0923 15.6687 9.96184 16 9.96184C16.3313 9.96184 16.6492 10.0923 16.885 10.325L20.5 13.94V6.74997ZM16 11.56L14.31 13.25L19.525 18.465C20.085 18.34 20.5 17.845 20.5 17.25V16.06L16 11.56ZM4.63299 18.49C4.67033 18.496 4.70933 18.4993 4.74999 18.5H15.315L16.815 20H4.74499C4.01606 19.9987 3.31735 19.7085 2.80191 19.1931C2.28647 18.6776 1.99632 17.9789 1.995 17.25V6.74997C1.995 6.29497 2.11 5.86997 2.305 5.48997L3.505 6.68997C3.505 6.70997 3.49999 6.74997 3.49999 6.74997V17.26C3.49999 17.315 3.505 17.375 3.515 17.43L7.865 13.08C8.10079 12.8473 8.41873 12.7168 8.74999 12.7168C9.08126 12.7168 9.3992 12.8473 9.635 13.08L12.06 15.505L11 16.565L8.74999 14.315L4.57999 18.485L4.63299 18.49Z" fill-rule="evenodd" clip-rule="evenodd" fill="#295173"/>
      </svg>
      {{-- <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M4 2H20C21.103 2 22 2.897 22 4V16C22 17.103 21.103 18 20 18H17V21.767L10.723 18H4C2.897 18 2 17.103 2 16V4C2 2.897 2.897 2 4 2ZM4 16H11.277L15 18.233V16H20V4H4V16Z" fill="#295173"/>
        <line x1="6.75" y1="8.25" x2="14.25" y2="8.25" stroke="#295173" stroke-width="1.5" stroke-linecap="round"/>
        <line x1="9.75" y1="11.25" x2="14.25" y2="11.25" stroke="#295173" stroke-width="1.5" stroke-linecap="round"/>
      </svg> --}}
      <a href="{{ route('admin.images-cleaner.index') }}" class="btn-menu-item @if(request()->routeIs('admin.images-cleaner.index')) active @endif">{{ ___('Images cleaner')}}</a>
    </div>
    <div class="sidebar-menu-box" id="menuUsers">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M9 13C11.2091 13 13 11.2091 13 9C13 6.79086 11.2091 5 9 5C6.79086 5 5 6.79086 5 9C5 11.2091 6.79086 13 9 13Z" stroke="#295173" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M16 19C16 15.686 12.866 13 9 13C5.134 13 2 15.686 2 19M15 13C15.6684 13 16.3261 12.8324 16.9131 12.5127C17.5 12.193 17.9975 11.7313 18.3601 11.1698C18.7227 10.6083 18.9388 9.96494 18.9886 9.29841C19.0385 8.63189 18.9205 7.9635 18.6456 7.3543C18.3706 6.7451 17.9473 6.21453 17.4144 5.81105C16.8816 5.40757 16.2561 5.14404 15.5952 5.04456C14.9342 4.94507 14.2589 5.01279 13.6309 5.24154C13.0028 5.47028 12.4421 5.85275 12 6.354" stroke="#295173" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M22 19C22 15.686 18.866 13 15 13C14.193 13 12.897 12.707 12 11.765" stroke="#295173" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <a href="{{ route('admin.users.index') }}" class="btn-menu-item @if(request()->routeIs('admin.users.index')) active @endif">{{ ___('Users')}}</a>
    </div>
    <div class="sidebar-menu-box" id="menuMails">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M22 6C22 4.9 21.1 4 20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6ZM20 6L12 11L4 6H20ZM20 18H4V8L12 13L20 8V18Z" fill="#295173"/>
      </svg>
      <a href="{{ route('admin.mails.index') }}" class="btn-menu-item @if(request()->routeIs('admin.mails.index')) active @endif">{{ ___('Mails')}}</a>
    </div>
    <div class="sidebar-menu-box" id="menuNotifications">
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M4 2H20C21.103 2 22 2.897 22 4V16C22 17.103 21.103 18 20 18H17V21.767L10.723 18H4C2.897 18 2 17.103 2 16V4C2 2.897 2.897 2 4 2ZM4 16H11.277L15 18.233V16H20V4H4V16Z" fill="#295173"/>
        <line x1="6.75" y1="8.25" x2="14.25" y2="8.25" stroke="#295173" stroke-width="1.5" stroke-linecap="round"/>
        <line x1="9.75" y1="11.25" x2="14.25" y2="11.25" stroke="#295173" stroke-width="1.5" stroke-linecap="round"/>
      </svg>
      <a href="{{ route('admin.notifications.index') }}" class="btn-menu-item @if(request()->routeIs('admin.notifications.index')) active @endif">{{ ___('Notifications')}}</a>
    </div>
    <div class="sidebar-menu-box" id="menuGuides">
      {{-- <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M4 2H20C21.103 2 22 2.897 22 4V16C22 17.103 21.103 18 20 18H17V21.767L10.723 18H4C2.897 18 2 17.103 2 16V4C2 2.897 2.897 2 4 2ZM4 16H11.277L15 18.233V16H20V4H4V16Z" fill="#295173"/>
        <line x1="6.75" y1="8.25" x2="14.25" y2="8.25" stroke="#295173" stroke-width="1.5" stroke-linecap="round"/>
        <line x1="9.75" y1="11.25" x2="14.25" y2="11.25" stroke="#295173" stroke-width="1.5" stroke-linecap="round"/>
      </svg> --}}
      <svg class="menu-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M4 2H20C21.103 2 22 2.897 22 4V16C22 17.103 21.103 18 20 18H17V21.767L10.723 18H4C2.897 18 2 17.103 2 16V4C2 2.897 2.897 2 4 2ZM4 16H11.277L15 18.233V16H20V4H4V16Z" fill="#295173"/>
        <line x1="11.5" y1="14.5" x2="11.5" y2="10.5" stroke="#1B1357" stroke-width="2" stroke-linecap="round"/>
        <circle cx="11.5" cy="6.5" r="1.5" fill="#295173"/>
      </svg>
      <a href="{{ route('admin.guides.index') }}" class="btn-menu-item @if(request()->routeIs('admin.guides.index')) active @endif">{{ ___('Guides')}}</a>
    </div>
  </div>
</div>