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

                  <li class="nav-item d-none d-md-block">
                      <a href="./index.html" class="nav-link">
                          <i class="bi bi-grid-1x2 me-1" aria-hidden="true"></i>
                          پیش‌نمایش زنده
                      </a>
                  </li>
                  <li class="nav-item d-none d-md-block">
                      <a href="./docs/introduction.html" class="nav-link">
                          <i class="bi bi-book me-1" aria-hidden="true"></i>
                          مستندات
                      </a>
                  </li>
              </ul>
              <!--end::Start Navbar Links-->

              <!--begin::Navbar Search-->
              <form class="navbar-search d-none d-xl-block ms-3" role="search" action="./pages/search-results.html">
                  <label for="navbar-search-input" class="visually-hidden">جستجو</label>
                  <div class="navbar-search-field">
                      <input type="search" id="navbar-search-input" name="q" class="form-control"
                          placeholder="جستجو..." autocomplete="off" />
                      <button class="navbar-search-submit" type="submit" aria-label="Submit search">
                          <i class="bi bi-search" aria-hidden="true"></i>
                      </button>
                  </div>
              </form>
              <!--end::Navbar Search-->

              <!--begin::End Navbar Links-->
              <ul class="navbar-nav ms-auto">
                  <!--begin::Search (small screens: the field above is hidden, so link to the search page)-->
                  <li class="nav-item d-xl-none">
                      <a class="nav-link" href="./pages/search-results.html" aria-label="Search">
                          <i class="bi bi-search" aria-hidden="true"></i>
                      </a>
                  </li>
                  <!--end::Search-->
                  <!--begin::Messages Dropdown Menu-->
                  {{-- <li class="nav-item dropdown">
                      <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-label="Messages: 3 unread">
                          <i class="bi bi-chat-text"></i>
                          <span class="navbar-badge badge text-bg-danger">۳</span>
                      </a>
                      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                          <a href="#" class="dropdown-item">
                              <!--begin::Message-->
                              <div class="d-flex">
                                  <div class="flex-shrink-0">
                                      <img src="./assets/img/user1-128x128.jpg" alt=""
                                          class="img-size-50 rounded-circle me-3" />
                                  </div>
                                  <div class="flex-grow-1">
                                      <p class="dropdown-item-title">
                                          برد دیزل
                                          <span class="float-end fs-7 text-danger"><i
                                                  class="bi bi-star-fill"></i></span>
                                      </p>
                                      <p class="fs-7">هر وقت تونستی بهم زنگ بزن...</p>
                                      <p class="fs-7 text-secondary">
                                          <i class="bi bi-clock-fill me-1"></i> ۴ ساعت پیش
                                      </p>
                                  </div>
                              </div>
                              <!--end::Message-->
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item">
                              <!--begin::Message-->
                              <div class="d-flex">
                                  <div class="flex-shrink-0">
                                      <img src="./assets/img/user8-128x128.jpg" alt=""
                                          class="img-size-50 rounded-circle me-3" />
                                  </div>
                                  <div class="flex-grow-1">
                                      <p class="dropdown-item-title">
                                          جان پیرس
                                          <span class="float-end fs-7 text-secondary">
                                              <i class="bi bi-star-fill"></i>
                                          </span>
                                      </p>
                                      <p class="fs-7">پیامت رو گرفتم داداش</p>
                                      <p class="fs-7 text-secondary">
                                          <i class="bi bi-clock-fill me-1"></i> ۴ ساعت پیش
                                      </p>
                                  </div>
                              </div>
                              <!--end::Message-->
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item">
                              <!--begin::Message-->
                              <div class="d-flex">
                                  <div class="flex-shrink-0">
                                      <img src="./assets/img/user3-128x128.jpg" alt=""
                                          class="img-size-50 rounded-circle me-3" />
                                  </div>
                                  <div class="flex-grow-1">
                                      <p class="dropdown-item-title">
                                          نورا سیلوستر
                                          <span class="float-end fs-7 text-warning">
                                              <i class="bi bi-star-fill"></i>
                                          </span>
                                      </p>
                                      <p class="fs-7">موضوع اینجا قرار می‌گیرد</p>
                                      <p class="fs-7 text-secondary">
                                          <i class="bi bi-clock-fill me-1"></i> ۴ ساعت پیش
                                      </p>
                                  </div>
                              </div>
                              <!--end::Message-->
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item dropdown-footer">مشاهده همه پیام‌ها</a>
                      </div>
                  </li> --}}
                  <!--end::Messages Dropdown Menu-->

                  <!--begin::Notifications Dropdown Menu-->
                  <li class="nav-item dropdown">
                      <a class="nav-link" data-bs-toggle="dropdown" href="#"
                          aria-label="Notifications: 15 unread">
                          <i class="bi bi-bell-fill"></i>
                          <span class="navbar-badge badge text-bg-warning">۱۵</span>
                      </a>
                      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                          <span class="dropdown-item dropdown-header">۱۵ اعلان</span>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item">
                              <i class="bi bi-envelope me-2"></i> ۴ پیام جدید
                              <span class="float-end text-secondary fs-7">۳ دقیقه</span>
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item">
                              <i class="bi bi-people-fill me-2"></i> ۸ درخواست دوستی
                              <span class="float-end text-secondary fs-7">۱۲ ساعت</span>
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item">
                              <i class="bi bi-file-earmark-fill me-2"></i> ۳ گزارش جدید
                              <span class="float-end text-secondary fs-7">۲ روز</span>
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item dropdown-footer"> مشاهده همه اعلان‌ها </a>
                      </div>
                  </li>
                  <!--end::Notifications Dropdown Menu-->

                  <!--begin::Language Menu-->
                  <li class="nav-item dropdown">
                      <a class="nav-link" href="#" id="language-menu" data-bs-toggle="dropdown"
                          aria-expanded="false" aria-label="Change language, current language English">
                          <i class="bi bi-translate" aria-hidden="true"></i>
                      </a>
                      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="language-menu">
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
                      <a class="nav-link" href="#" data-lte-toggle="fullscreen"
                          aria-label="Toggle fullscreen">
                          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                      </a>
                  </li>
                  <!--end::Fullscreen Toggle-->

                  <!--begin::Color Mode Toggle (#6010)-->
                  <li class="nav-item dropdown">
                      <a class="nav-link" href="#" id="bd-theme" aria-label="Toggle color scheme"
                          data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                          <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                          <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
                      </a>
                      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme"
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
                          data-bs-toggle="dropdown" role="button" aria-expanded="false">
                          <img src="{{ Vite::asset('resources/images/user2-160x160.jpg') }}" alt="User Image"
                              class="user-image rounded-circle shadow" width="32" height="32">
                          <span class="d-none d-xl-inline">الکساندر پیرس</span>
                      </a>

                      <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                          <!--begin::User Image-->
                          <li class="user-header text-bg-primary">
                              <img src="{{ Vite::asset('resources/images/user2-160x160.jpg') }}"
                                  class="rounded-circle shadow" alt="Alexander Pierce" />
                              <p>
                                  الکساندر پیرس - توسعه‌دهنده وب
                                  <small>عضویت از نوامبر ۲۰۲۳</small>
                              </p>
                          </li>
                          <!--end::User Image-->
                          <!--begin::Menu Body-->
                          <li class="user-body">
                              <!--begin::Row-->
                              <div class="row">
                                  <div class="col-4 text-center">
                                      <a href="#">دنبال‌کننده‌ها</a>
                                  </div>
                                  <div class="col-4 text-center">
                                      <a href="#">فروش</a>
                                  </div>
                                  <div class="col-4 text-center">
                                      <a href="#">دوستان</a>
                                  </div>
                              </div>
                              <!--end::Row-->
                          </li>
                          <!--end::Menu Body-->
                          <!--begin::Menu Footer-->
                          <li class="user-footer d-flex justify-content-between align-items-center">
                              <a href="#" class="btn btn-outline-secondary">پروفایل</a>

                              {{-- فرم خروج --}}
                              <form action="{{ route('logout') }}" method="POST" class="m-0">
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
