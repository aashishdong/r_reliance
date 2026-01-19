<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" 
     data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" 
     data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    
    <!--begin::Logo-->
    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
        <a href="<?php echo e(route('dashboard')); ?>">
            <img alt="Logo" src="<?php echo e(asset('metronic/media/logos/default-dark.svg')); ?>" class="h-25px app-sidebar-logo-default" />
            <img alt="Logo" src="<?php echo e(asset('metronic/media/logos/default-small.svg')); ?>" class="h-20px app-sidebar-logo-minimize" />
        </a>
        
        <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary body-bg h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" 
             data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
            <i class="ki-duotone ki-double-left fs-2 rotate-180">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div>
    </div>
    <!--end::Logo-->
    
    <!--begin::sidebar menu-->
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" 
             data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" 
             data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" 
             data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" 
             data-kt-scroll-save-state="true">
            
            <div class="menu menu-column menu-rounded menu-sub-indention px-3" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
                
                <!--begin::Dashboard-->
                <div class="menu-item">
                    <a class="menu-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-element-11 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                            </i>
                        </span>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </div>
                <!--end::Dashboard-->
                
                <?php
                    $unreadCount = \Modules\Messages\Models\Message::where('is_read', false)->count();
                ?>

                <!--begin::Messages-->
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion <?php echo e(request()->is('messages*') || request()->is('message-subjects*') ? 'here show' : ''); ?>">
                    <span class="menu-link">
                        <span class="menu-icon">
                             <i class="ki-duotone ki-sms fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Messages</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                            <span class="badge badge-circle badge-danger ms-2"><?php echo e($unreadCount); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('messages.*') ? 'active' : ''); ?>" href="<?php echo e(route('messages.index')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Inbox</span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                                    <span class="badge badge-circle badge-danger ms-2"><?php echo e($unreadCount); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('subjects.*') ? 'active' : ''); ?>" href="<?php echo e(route('subjects.index')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Message Subjects</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!--end::Messages-->
                  <!--begin::Homepage Content-->
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion <?php echo e(request()->is('homepage/*') ? 'here show' : ''); ?>">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-home-2 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Homepage</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        
                        <!-- Hero Section -->
                        <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('homepage.hero.*') ? 'active' : ''); ?>" href="<?php echo e(route('homepage.hero.index')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Hero Section</span>
                            </a>
                        </div>
                        
                        <!-- Partners -->
                        <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('homepage.partners.*') ? 'active' : ''); ?>" href="<?php echo e(route('homepage.partners.index')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Partners</span>
                            </a>
                        </div>
                        
                        <!-- Testimonials -->
                        <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('homepage.testimonials.*') ? 'active' : ''); ?>" href="<?php echo e(route('homepage.testimonials.index')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Testimonials</span>
                            </a>
                        </div>
                        

                        
                         <!-- Impact Stats -->
                         <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('homepage.impact-stats.*') ? 'active' : ''); ?>" href="<?php echo e(route('homepage.impact-stats.index')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Impact Stats</span>
                            </a>
                        </div>
                        
                    </div>
                </div>
                <!--end::Homepage Content-->

                <!--begin::Authors-->
                <div class="menu-item">
                    <a class="menu-link <?php echo e(request()->routeIs('authors.*') ? 'active' : ''); ?>" href="<?php echo e(route('authors.index')); ?>">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-profile-user fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                            </i>
                        </span>
                        <span class="menu-title">Authors</span>
                    </a>
                </div>
                <!--end::Authors-->
                <!--begin::Books-->
                <div class="menu-item">
                    <a class="menu-link <?php echo e(request()->routeIs('books.*') ? 'active' : ''); ?>" href="<?php echo e(route('books.index')); ?>">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-book fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </span>
                        <span class="menu-title">Books</span>
                    </a>
                </div>
                <!--end::Books-->
                
              
                
                <!--begin::Blogs-->
                <div class="menu-item">
                    <a class="menu-link <?php echo e(request()->routeIs('blogs.*') ? 'active' : ''); ?>" href="<?php echo e(route('blogs.index')); ?>">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-message-text-2 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </span>
                        <span class="menu-title">Blogs</span>
                    </a>
                </div>
                <!--end::Blogs-->
                
                <!--begin::Videos-->
                <div class="menu-item">
                    <a class="menu-link <?php echo e(request()->routeIs('videos.*') ? 'active' : ''); ?>" href="<?php echo e(route('videos.index')); ?>">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-youtube fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Videos</span>
                    </a>
                </div>
                <!--end::Videos-->
                
                <!--begin::Distributors-->
                <div class="menu-item">
                    <a class="menu-link <?php echo e(request()->routeIs('distributors.*') ? 'active' : ''); ?>" href="<?php echo e(route('distributors.index')); ?>">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-shop fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                <span class="path5"></span>
                            </i>
                        </span>
                        <span class="menu-title">Distributors</span>
                    </a>
                </div>
                <!--end::Distributors-->


                
                <!--begin::About Us-->
                <div class="menu-item">
                    <a class="menu-link <?php echo e(request()->routeIs('about-us.*') ? 'active' : ''); ?>" href="<?php echo e(route('about-us.edit')); ?>">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-information-5 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </span>
                        <span class="menu-title">About Us</span>
                    </a>
                </div>
                <!--end::About Us-->
                
                
                



                
                <!--begin::Settings-->
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion <?php echo e(request()->is('settings/*') ? 'here show' : ''); ?>">
                    <span class="menu-link">
                        <span class="menu-icon">
                            <i class="ki-duotone ki-setting-2 fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="menu-title">Settings</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('global-settings.*') ? 'active' : ''); ?>" href="<?php echo e(route('global-settings.edit')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Company Profile</span>
                            </a>
                        </div>
                        <!-- Social Media -->
                        <div class="menu-item">
                            <a class="menu-link <?php echo e(request()->routeIs('settings.social-media.*') ? 'active' : ''); ?>" href="<?php echo e(route('settings.social-media.index')); ?>">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Social Media</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!--end::Settings-->
                
            </div>
        </div>
    </div>
    <!--end::sidebar menu-->
    
    <!--begin::Footer-->
    <div class="app-sidebar-footer flex-column-auto pt-2 pb-6 px-6" id="kt_app_sidebar_footer">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-flex flex-center btn-custom btn-primary overflow-hidden text-nowrap px-0 h-40px w-100">
                <span class="btn-label">Logout</span>
                <i class="ki-duotone ki-exit-right fs-2 m-0">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </button>
        </form>
    </div>
    <!--end::Footer-->
</div>
<!--end::Sidebar-->
<?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\resources\views/layouts/backend_components/components/sidebar.blade.php ENDPATH**/ ?>