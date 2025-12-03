 <div class="app-header-area">
     <header class="app-header" id="header">
         <div class="app-header-inner">
             <div class="app-header-left">
                 <div class="d-flex align-center gap-15">
                     <div class="app-header-element">
                         <a class="sidebar-toggle-bar" id="sidebarToggle" href="javascript:void(0);">
                             <div class="sidebar-menu-bar">
                                 <span></span>
                                 <span></span>
                                 <span></span>
                             </div>
                         </a>
                     </div>
                     <div class="app-header-ls-logo">
                         <!-- large screen logo -->
                         <a class="app-header-ls-dark-logo" href="index-2.html">
                             <img src="<?php echo e(URL::asset('assets/admin/images/logo/logo-black.svg')); ?>" alt="image">
                         </a>
                         <a class="app-header-ls-light-logo" href="index-2.html">
                             <img src="<?php echo e(URL::asset('assets/admin/images/logo/logo-white.svg')); ?>" alt="image">
                         </a>
                     </div>
                     <div class="app-header-mobile-logo">
                         <a class="app-header-dark-logo" href="index-2.html">
                             <img src="<?php echo e(URL::asset('assets/admin/images/logo/mobile-logo.svg')); ?>" alt="image">
                         </a>
                         <a class="app-header-light-logo" href="index-2.html">
                             <img src="<?php echo e(URL::asset('assets/admin/images/logo/mobile-logo-light.svg')); ?>"
                                 alt="image">
                         </a>
                     </div>
                 </div>

             </div>
             <div class="app-header-right">
                 <div class="app-header-search-modal">
                     <button type="button" class="app-header-circle" data-bs-toggle="modal"
                         data-bs-target="#searchModal">
                         <i class="ri-search-line"></i>
                     </button>
                 </div>


                 <div class="app-header-switcher app-header-circle">
                     <div class="theme-switcher">
                         <i class="ri-sun-line change-theme theme-button"></i>
                     </div>
                 </div>

                 <div class="app-header-fullscreen app-header-circle cursor-pointer">
                     <div onclick="javascript:toggleFullScreen()">
                         <i class="ri-fullscreen-line"></i>
                     </div>
                 </div>


                 <div class="app-header-user">
                     <div class="dropdown">
                         <a class="dropdown-toggle" href="javascript:void(0);" role="button" data-bs-toggle="dropdown"
                             aria-expanded="false">
                             <div class="author">
                                 <div class="author-thumb">
                                     <img src="<?php echo e(URL::asset('assets/admin/images/avatar/avatar-thumb-001.webp')); ?>"
                                         alt="user">
                                 </div>
                                 <h6 class="author-name lh-1"><?php echo e(Auth::user()->name ?? ''); ?></h6>
                             </div>
                         </a>
                         <ul class="dropdown-menu">
                             <li class="bd-user-info-list"><a href="app-user-account.html"><i
                                         class="ri-user-line"></i>Profile</a>
                             </li>
                             <li class="bd-user-info-list"><a href="app-user-billing.html"><i
                                         class="ri-bank-card-line"></i>Plans & Billing</a></li>
                             <li class="bd-user-info-list"><a href="app-user-security.html"><i
                                         class="ri-settings-2-line"></i>Profile Settings</a></li>
                             <li class="bd-user-info-list">
                                 <a href="javascript:void(0)" data-url="<?php echo e(route('admin.logout')); ?>" data-method="POST"
                                     class="click_ajax_button">
                                     <i class="ri-logout-circle-line"></i> Logout
                                 </a>
                             </li>

                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </header>
     <div class="body__overlay"></div>
 </div>
<?php /**PATH D:\xampp8.2\htdocs\Sam\resources\views/admin/components/topbar.blade.php ENDPATH**/ ?>