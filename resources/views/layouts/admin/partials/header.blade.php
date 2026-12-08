      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
          <!--begin::Container-->
          <div class="container-fluid">
              <!--begin::Start Navbar Links-->
              <ul class="navbar-nav">
                  <li class="nav-item">
                      <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                          aria-label="Toggle sidebar">
                          <i class="bi bi-list"></i>
                      </a>
                  </li>
              </ul>
              <!--end::Start Navbar Links-->
              <!-- گروه آیکون‌ها و منوی کاربر -->

              <!--begin::End Navbar Links-->
              <ul class="navbar-nav">

                  <!--begin::Search (small screens: the field above is hidden, so link to the search page)-->
                  <li class="nav-item d-xl-none">
                      <a class="nav-link" href="./pages/search-results.html" aria-label="Search">
                          <i class="bi bi-search" aria-hidden="true"></i>
                      </a>
                  </li>
                  <!--end::Search-->
                  <!--begin::Language Menu-->
                  <li class="nav-item dropdown">
                      <a class="nav-link" href="#" id="language-menu" data-bs-toggle="dropdown" data-bs-display="static"
                          aria-expanded="false" aria-label="Change language, current language English">
                          <i class="bi bi-translate" aria-hidden="true"></i>
                      </a>
                      <ul class="dropdown-menu" aria-labelledby="language-menu">
                          <li>
                              <a class="dropdown-item active" href="#" hreflang="en" aria-current="true">
                                  English
                                  <i class="bi bi-check-lg ms-2" aria-hidden="true"></i>
                              </a>
                          </li>
                          <li><a class="dropdown-item" href="#" hreflang="es">Español</a></li>
                          <li><a class="dropdown-item" href="#" hreflang="fr">Français</a></li>
                          <li><a class="dropdown-item" href="#" hreflang="de">Deutsch</a></li>
                          <li><a class="dropdown-item" href="#" hreflang="ar">العربية</a></li>
                      </ul>
                  </li>
                  <!--end::Language Menu-->

                  <!--begin::Fullscreen Toggle-->
                  <li class="nav-item">
                      <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                      </a>
                  </li>
                  <!--end::Fullscreen Toggle-->

                  <!--begin::Color Mode Toggle (#6010)-->
                  <li class="nav-item dropdown">
                      <a class="nav-link" href="#" id="bd-theme" aria-label="Toggle color scheme"
                          data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                          <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                          <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                          <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
                      </a>
                      <ul class="dropdown-menu" aria-labelledby="bd-theme"
                          style="--bs-dropdown-min-width: 8rem">
                          <li>
                              <button type="button" class="dropdown-item d-flex align-items-center"
                                  data-bs-theme-value="light" aria-pressed="false">
                                  <i class="bi bi-sun-fill me-2"></i>
                                  روشن
                                  <i class="bi bi-check-lg ms-auto d-none"></i>
                              </button>
                          </li>
                          <li>
                              <button type="button" class="dropdown-item d-flex align-items-center"
                                  data-bs-theme-value="dark" aria-pressed="false">
                                  <i class="bi bi-moon-fill me-2"></i>
                                  تیره
                                  <i class="bi bi-check-lg ms-auto d-none"></i>
                              </button>
                          </li>
                          <li>
                              <button type="button" class="dropdown-item d-flex align-items-center active"
                                  data-bs-theme-value="auto" aria-pressed="true">
                                  <i class="bi bi-circle-half me-2"></i>
                                  خودکار
                                  <i class="bi bi-check-lg ms-auto d-none"></i>
                              </button>
                          </li>
                      </ul>
                  </li>
                  <!--end::Color Mode Toggle-->

                  <!--begin::User Menu Dropdown-->
                  <li class="nav-item dropdown user-menu">
                      <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                          data-bs-toggle="dropdown" data-bs-display="static" role="button" aria-expanded="false">
                          <img src="{{ Vite::asset('resources/images/user2-160x160.jpg') }}" alt="User Image"
                              class="user-image rounded-circle shadow" width="32" height="32">
                          <span class="d-none d-xl-inline">
                              {{ auth()->user()->name }} {{ auth()->user()->last_name }}
                          </span>
                      </a>

                      <ul class="dropdown-menu dropdown-menu-lg">

                          <!--begin::User Image-->
                          <li class="user-header text-bg-primary">
                              <img src="{{ Vite::asset('resources/images/user2-160x160.jpg') }}"
                                  class="rounded-circle shadow" alt="Alexander Pierce" />
                              <p>
                                  {{ auth()->user()->name }} {{ auth()->user()->last_name }} - مدیر سیستم
                                  <small>عضویت از {{ auth()->user()->created_at?->diffForHumans() ?? 'نامشخص' }}</small>
                              </p>
                          </li>
                          <!--end::User Image-->

                          <!--begin::Menu Footer-->
                          <li class="user-footer d-flex justify-content-between align-items-center">
                              <a href="{{ route('admin.profile.edit') }}"
                                  class="btn btn-outline-secondary">پروفایل</a>

                              {{-- فرم خروج --}}
                              <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                                  @csrf
                                  <button type="submit" class="btn btn-outline-danger">
                                      خروج
                                  </button>
                              </form>
                          </li>
                          <!--end::Menu Footer-->
                      </ul>
                  </li>
                  <!--end::User Menu Dropdown-->

              </ul>
              <!--end::End Navbar Links-->
          </div>
          <!--end::Container-->
      </nav>
      <!--end::Header-->
