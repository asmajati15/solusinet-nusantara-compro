<!--- Sidemenu -->
<div id="sidebar-menu">
  <!-- Left Menu Start -->
  <ul class="metismenu list-unstyled" id="side-menu">
    <li class="menu-title" data-key="t-menu">Menu Utama</li>
    <li>
      <a href="{{ route('admin.dashboard.index') }}">
        <i class="bx bx-globe"></i>
        <span data-key="t-dashboard">Dashboard</span>
      </a>
    </li>
    
    <li>
      <a href="{{ route('admin.subscription.index') }}">
        <i class="bx bx-user"></i>
        <span data-key="t-dashboard">Langganan</span>
      </a>
    </li>
    
    <li>
      <a href="{{ route('admin.contact.index') }}">
        <i class="bx bx-contact-book"></i>
        <span data-key="t-dashboard">Kontak Masuk</span>
      </a>
    </li>
    
    <li class="menu-title" data-key="t-menu">Content Management</li>
    
    @if (Auth::guard('admin')->user()->hasPermissionTo('service.index'))
      <li>
        <a href="{{ route('admin.service.index') }}">
          <i class='bx bx-cog'></i>
          <span data-key="t-service">Layanan</span>
        </a>
      </li>
    @endif
    
    @if (Auth::guard('admin')->user()->hasPermissionTo('product.index'))
      <li>
        <a href="{{ route('admin.product.index') }}">
          <i class='bx bx-package'></i>
          <span data-key="t-product">Paket Layanan</span>
        </a>
      </li>
    @endif
    
    @if (Auth::guard('admin')->user()->hasPermissionTo('news.index'))
      <li>
        <a href="{{ route('admin.news.index') }}">
          <i class='bx bx-news'></i>
          <span data-key="t-news">Berita</span>
        </a>
      </li>
    @endif
    
    @if (Auth::guard('admin')->user()->hasPermissionTo('gallery.index'))
      <li>
        <a href="{{ route('admin.gallery.index') }}">
          <i class='bx bx-images'></i>
          <span data-key="t-gallery">Galeri</span>
        </a>
      </li>
    @endif
    
    <li class="menu-title" data-key="t-menu">Admin Settings</li>
    
    @if (Auth::guard('admin')->user()->hasPermissionTo('admin-user.index') || Auth::guard('admin')->user()->hasPermissionTo('role.index') || Auth::guard('admin')->user()->hasPermissionTo('permission.index'))
      <li>
        <a href="javascript: void(0);" class="has-arrow">
          <i class='bx bx-right-arrow-circle'></i>
          <span data-key="t-authentication">Admin</span>
        </a>
        <ul class="sub-menu" aria-expanded="false">
          @if (Auth::guard('admin')->user()->hasPermissionTo('admin-user.index'))
            <li><a href="{{ route('admin.admin-user.index') }}" data-key="t-login">Pengguna</a></li>
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('role.index'))
            <li><a href="{{ route('admin.role.index') }}" data-key="t-register">Role</a></li>
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('permission.index'))
            <li><a href="{{ route('admin.permission.index') }}" data-key="t-register">Permission</a></li>
          @endif
        </ul>
      </li>
    @endif
  </ul>
</div>
<!-- Sidebar -->
