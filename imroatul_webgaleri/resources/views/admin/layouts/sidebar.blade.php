<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
      <a href="/" class="app-brand-link">
        <span class="app-brand-logo demo">
          <svg
            width="25"
            viewBox="0 0 25 42"
            version="1.1"
            xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink"
          >
            <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
              <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                <g id="Icon" transform="translate(27.000000, 15.000000)">
                  <g id="Mask" transform="translate(0.000000, 8.000000)">
                    <mask id="mask-2" fill="white">
                      <use xlink:href="#path-1"></use>
                    </mask>
                    <use fill="#696cff" xlink:href="#path-1"></use>
                    <g id="Path-3" mask="url(#mask-2)">
                      <use fill="#696cff" xlink:href="#path-3"></use>
                      <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3"></use>
                    </g>
                    <g id="Path-4" mask="url(#mask-2)">
                      <use fill="#696cff" xlink:href="#path-4"></use>
                      <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4"></use>
                    </g>
                  </g>
                  <g
                    id="Triangle"
                    transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) "
                  >
                    <use fill="#696cff" xlink:href="#path-5"></use>
                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                  </g>
                </g>
              </g>
            </g>
          </svg>
        </span>
        <span class="app-brand-text menu-text fw-bolder ms-2">{{ auth()->user()->name }}</span>
      </a>

     
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
      <!-- Dashboard -->
      <li class="menu-item ">
  <a href="/dashboard" class="menu-link">
    <i class="menu-icon tf-icons bx bx-home-circle"></i>
    <div data-i18n="Analytics">Dashboard</div>
  </a>
</li>
<li class="menu-item ">
  <a href="/profil" class="menu-link">
    <i class="menu-icon tf-icons bx bx-user"></i>
    <div data-i18n="Analytics">Profil Saya</div>
  </a>
</li>

@if (auth()->user()->level == 'admin')
<li class="menu-item ">
  <a href="/user" class="menu-link">
    <i class="menu-icon tf-icons bx bx-user-circle"></i>
    <div data-i18n="Analytics">User</div>
  </a>
</li>
<li class="menu-item ">
  <a href="/bank" class="menu-link">
    <i class="menu-icon tf-icons bx bx-money"></i>
    <div data-i18n="Analytics">Bank</div>
  </a>
</li>
<li class="menu-item ">
  <a href="/kategori" class="menu-link">
    <i class="menu-icon tf-icons bx bx-food-menu"></i>
    <div data-i18n="Analytics">kategori</div>
  </a>
</li>
@endif
<li class="menu-item ">
  <a href="/produk" class="menu-link">
    <i class="menu-icon tf-icons bx bx-file"></i>
    <div data-i18n="Analytics">Produk</div>
  </a>
</li>
<li class="menu-item ">
  <a href="/transaksi" class="menu-link">
    <i class="menu-icon tf-icons bx bx-folder"></i>
    <div data-i18n="Analytics">Transaksi</div>
  </a>
</li>
@if (auth()->user()->level == 'user')
<li class="menu-item ">
  <a href="/penjualan" class="menu-link">
    <i class="menu-icon tf-icons bx bx-folder"></i>
    <div data-i18n="Analytics">Penjualan</div>
  </a>
</li>
@elseif (auth()->user()->level == 'admin')
<li class="menu-item ">
  <a href="/laporan" class="menu-link">
    <i class="menu-icon tf-icons bx bx-folder"></i>
    <div data-i18n="Analytics">Laporan</div>
  </a>
</li>
@endif
    </ul>
  </aside>