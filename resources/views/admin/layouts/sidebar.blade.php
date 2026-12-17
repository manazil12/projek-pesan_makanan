<div class="deznav">
    <div class="deznav-scroll dz-scroll">
        <ul class="metismenu" id="menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="ai-icon">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-notepad"></i>
                    <span class="nav-text">Orders</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('admin.orders') }}">Orders</a></li>
                    <li><a href="{{ route('admin.orders-id') }}">Order ID</a></li>
                </ul>
            </li>

            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-television"></i>
                    <span class="nav-text">Menu</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('admin.menu-cread') }}">Menu-Cread</a></li>
                    <li><a href="{{ route('admin.product-grid') }}">Product Grid</a></li>
                    <li><a href="{{ route('admin.product-list') }}">Product List</a></li>
                    <li><a href="{{ route('admin.product-detail') }}">Product Details</a></li>
                </ul>
            </li>

            <li>
                <a href="{{ route('admin.invoice') }}" aria-expanded="false">
                    <i class="flaticon-381-user-7"></i>
                    <span class="nav-text">Invoice</span>
                </a>
            </li>

           <li>
                <a href="{{ route('admin.app-profile') }}" aria-expanded="false">
                    <i class="flaticon-381-television"></i>
                    <span class="nav-text">Profile</span>
                </a>
            </li>

            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-layer-1"></i>
                    <span class="nav-text">Pages</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('admin.page-login') }}">Login</a></li>
                    <li><a href="{{ route('admin.page-lock-screen') }}">Lock Screen</a></li>
                </ul>
            </li>
        </ul>

        <div class="add-menu-sidebar">
            <img src="{{ asset('assets/images/food-serving.png') }}" alt="/">
            <p class="mb-3">Organize your menus through button bellow</p>
            <span class="fs-12 d-block mb-3">Lorem ipsum dolor sit amet</span>
            <a href="javascript:void(0)" class="btn btn-secondary btn-rounded" data-bs-toggle="modal" data-bs-target="#addOrderModalside">+Add Menus</a>
        </div>

        <div class="copyright">
            <p><strong>Sego Restaurant Admin Dashboard</strong> © 2023 All Rights Reserved</p>
            <p>Made with <span class="heart"></span> by DexignZone</p>
        </div>
    </div>
</div>