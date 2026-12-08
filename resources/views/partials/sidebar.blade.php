      <!--begin::Sidebar-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body shadow custom-light-sidebar">

          <!--begin::Sidebar Brand-->
          <div class="sidebar-brand">
              <!--begin::Brand Link-->
              <a href="./index.html" class="brand-link">
                  <!--begin::Brand Image-->
                  <img src="{{ Vite::asset('resources/images/AdminLTELogo.png') }}" alt="لوگوی ادمین‌ال‌تی‌ئی"
                      class="brand-image">

                  <!--end::Brand Image-->
                  <!--begin::Brand Text-->
                  <span class="brand-text fw-light">AdminLTE 4</span>
                  <!--end::Brand Text-->
              </a>
              <!--end::Brand Link-->
          </div>
          <!--end::Sidebar Brand-->
          <!--begin::Sidebar Search-->
          <div class="sidebar-search" role="search">
              <label for="sidebar-search-input" class="visually-hidden">فیلتر منو</label>
              <input type="search" id="sidebar-search-input" class="form-control form-control-sm"
                  placeholder="فیلتر منو..." autocomplete="off" data-lte-toggle="sidebar-search"
                  data-lte-target="#navigation" />
              <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
                  هیچ صفحه‌ای مطابقت ندارد.
              </p>
          </div>
          <!--end::Sidebar Search-->
          <!--begin::Sidebar Wrapper-->
          <div class="sidebar-wrapper">
              <nav class="mt-2" aria-label="ناوبری اصلی">
                  <!--begin::Sidebar Menu-->
                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false"
                      id="navigation">
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-speedometer"></i>
                              <p>
                                  داشبورد
                                  <i class="nav-arrow bi bi-chevron-right"></i>
                              </p>
                          </a>
                      </li>>
                  </ul>
                  <!--end::Sidebar Menu-->

                  <!-- Docs CTA (bottom of sidebar) -->
                  <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
                      <a href="./docs/introduction.html"
                          class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                          <i class="bi bi-book" aria-hidden="true"></i>
                          مشاهده مستندات
                      </a>
                  </div>
              </nav>
          </div>
          <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
