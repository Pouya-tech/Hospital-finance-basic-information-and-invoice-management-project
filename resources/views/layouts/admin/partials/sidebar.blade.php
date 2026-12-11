<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark" dir="rtl">
    {{-- برند سایدبار --}}
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <img src="{{ Vite::asset('resources/images/AdminLTELogo.png') }}" alt="لوگو"
                class="brand-image opacity-75 shadow">
            <span class="brand-text fw-light">پنل مدیریت</span>
        </a>
    </div>

    {{-- منو --}}
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="ناوبری اصلی">
            {{-- حتماً data-lte-toggle="treeview" باید روی ul اصلی باشد --}}
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'nav-link',
                        'active' => request()->routeIs('admin.dashboard'),
                    ])>
                        <i class="nav-icon bi bi-speedometer" aria-hidden="true"></i>
                        <p>داشبورد</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.admissions.index') }}" @class([
                        'nav-link',
                        'active' => request()->routeIs('admin.admissions.*'),
                    ])>
                        <i class="nav-icon bi bi-circle" aria-hidden="true"></i>
                        <p>پرونده ها</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.invoices.index') }}"
                        class="nav-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-receipt"></i>
                        <p>صورتحساب‌ها</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.doctor-invoices.index') }}"
                        class="nav-link {{ request()->routeIs('admin.doctor-invoices.*') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-receipt"></i>
                        <p>تسویه پزشکان</p>
                    </a>
                </li>

                @php
                    $moreIsActive = request()->routeIs(
                        'admin.specialties.*',
                        'admin.doctors.*',
                        'admin.patients.*',
                        'admin.insurances.*',
                        'admin.services.*',
                    );
                @endphp


                <li @class(['nav-item', 'menu-open' => $moreIsActive])>
                    <a href="javascript:void(0)" @class(['nav-link', 'active' => $moreIsActive]) id="btn-toggle-more">
                        <i class="nav-icon bi bi-three-dots" aria-hidden="true"></i>
                        <p>
                            اطاعات پایه
                            <i class="nav-arrow bi bi-chevron-left" aria-hidden="true"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.specialties.index') }}" @class([
                                'nav-link',
                                'active' => request()->routeIs('admin.specialties.*'),
                            ])>
                                <i class="nav-icon bi bi-heart-pulse" aria-hidden="true"></i>
                                <p>تخصص‌ها</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.doctors.index') }}" @class([
                                'nav-link',
                                'active' => request()->routeIs('admin.doctors.*'),
                            ])>
                                <i class="nav-icon bi bi-person-badge" aria-hidden="true"></i>
                                <p>پزشکان</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.patients.index') }}" @class([
                                'nav-link',
                                'active' => request()->routeIs('admin.patients.*'),
                            ])>
                                <i class="nav-icon bi bi-file-medical" aria-hidden="true"></i>
                                <p>بیماران</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.insurances.index') }}" @class([
                                'nav-link',
                                'active' => request()->routeIs('admin.insurances.*'),
                            ])>
                                <i class="nav-icon bi bi-shield-check" aria-hidden="true"></i>
                                <p>بیمه‌ها</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.services.index') }}" @class([
                                'nav-link',
                                'active' => request()->routeIs('admin.services.*'),
                            ])>
                                <i class="nav-icon bi bi-heart-pulse" aria-hidden="true"></i>
                                <p>سرویس‌ها</p>
                            </a>
                        </li>
                    </ul>
                </li>



            </ul>
        </nav>
    </div>
</aside>
