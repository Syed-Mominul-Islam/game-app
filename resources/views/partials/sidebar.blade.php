<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/home">
        <div class="sidebar-brand-icon">
            <!-- <img src="#" alt="Brand Logo" class="brand-logo"> -->
        </div>
        <div class="sidebar-brand-text mx-3">Live</div>
    </a>
    
    <div class="sidebar-menu mt-3">
        <ul class="nav flex-column">
            {{-- Dashboard --}}
            <li class="nav-item">
                <a href="/home" class="nav-link {{ Request::is('home') || Request::is('/') ? 'active' : '' }}">
                    <i class="fas fa-fw fa-gauge-high"></i>
                    <span class="nav-link-text">Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('role_user.index') }}" class="nav-link {{ Request::is('role_user*') ? 'active' : '' }}">
                    <i class="fas fa-fw fa-user-group"></i>
                    <span class="nav-link-text">Users</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('host.application') }}" class="nav-link {{ Request::is('/host/application') ? 'active' : '' }}">
                    <i class="fas fa-fw fa-file-contract"></i> 
                    <span class="nav-link-text">Host Application</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('host.users') }}" class="nav-link {{ Request::is('host/users') ? 'active' : '' }}">
                    <i class="fas fa-fw fa-user-tie"></i> 
                    <span class="nav-link-text">Hosts</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('agencies.index') }}" class="nav-link {{ Request::is('agencies*') ? 'active' : '' }}">
                    <i class="fas fa-fw fa-building-user"></i>
                    <span class="nav-link-text">Agency</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('coin-traders.index') }}" class="nav-link {{ Request::is('coin-traders*') ? 'active' : '' }}">
                    <i class="fas fa-fw fa-coins"></i>
                    <span class="nav-link-text">Coin Trader</span>
                </a>
            </li>
            
            
            <li class="nav-item">
                <a href="{{ route('role.features.index') }}" class="nav-link {{ Request::is('role-features*') ? 'active' : '' }}">
                    <i class="fas fa-gears"></i>
                    <span class="nav-link-text">Features</span>
                </a>
            </li>

            @php
                $isBannerActive = Request::is('splash-banners*') || 
                                  Request::is('home-banners*') || 
                                  Request::is('game-banners*') || 
                                  Request::is('gift-banners*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $isBannerActive ? 'active' : '' }}"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#bannerCollapse"
                   aria-expanded="{{ $isBannerActive ? 'true' : 'false' }}">
                    <i class="fas fa-fw fa-images"></i>
                    <span class="nav-link-text">Banners</span>
                    <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
                </a>

                <div class="collapse {{ $isBannerActive ? 'show' : '' }}" id="bannerCollapse">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('splash-banners.index') }}"
                               class="nav-link {{ Request::is('splash-banners*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-star"></i>
                                <span class="nav-link-text">Splash Banner</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('home-banners.index') }}"
                               class="nav-link {{ Request::is('home-banners*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-house"></i>
                                <span class="nav-link-text">Home</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('gift-banners.index') }}"
                               class="nav-link {{ Request::is('gift-banners*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-gift"></i>
                                <span class="nav-link-text">Gift Banner</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('game-banners.index') }}"
                               class="nav-link {{ Request::is('game-banners*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-gamepad"></i>
                                <span class="nav-link-text">Game Banner</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            @php
                $isSocialMediaActive = Request::is('social-media/posts') || 
                                       Request::is('social-media/video');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $isSocialMediaActive ? 'active' : '' }}"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#socialMediaCollapse"
                   aria-expanded="{{ $isSocialMediaActive ? 'true' : 'false' }}">
                    <i class="fas fa-fw fa-hashtag"></i>
                    <span class="nav-link-text">Social Media</span>
                    <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
                </a>

                <div class="collapse {{ $isSocialMediaActive ? 'show' : '' }}" id="socialMediaCollapse">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('contents.text') }}"
                               class="nav-link {{ Request::is('social-media/posts') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-newspaper"></i>
                                <span class="nav-link-text">Post</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('contents.video') }}"
                               class="nav-link {{ Request::is('social-media/video') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-video"></i>
                                <span class="nav-link-text">Video</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>


            @php
                $isRoomActive =
                    Request::is('rooms') ||
                    Request::is('rooms/*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $isRoomActive ? 'active' : '' }}"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#roomCollapse"
                   aria-expanded="{{ $isRoomActive ? 'true' : 'false' }}">
                    <i class="fas fa-fw fa-microphone"></i>
                    <span class="nav-link-text">Rooms</span>
                    <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
                </a>

                <div class="collapse {{ $isRoomActive ? 'show' : '' }}" id="roomCollapse">
                    <ul class="nav flex-column">

                        {{-- All Rooms --}}
                        <li class="nav-item">
                            <a href="{{ route('rooms.index') }}"
                               class="nav-link {{ Request::is('rooms') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-list"></i>
                                <span class="nav-link-text">All Rooms</span>
                            </a>
                        </li>

                        {{-- Live Rooms --}}
                        <li class="nav-item">
                            <a href="{{ route('rooms.index', ['status' => 'live']) }}"
                               class="nav-link {{ request('status') === 'live' ? 'active' : '' }}">
                                <i class="fas fa-fw fa-circle-play text-success"></i>
                                <span class="nav-link-text">Live Rooms</span>
                            </a>
                        </li>

                        {{-- Closed Rooms --}}
                        <li class="nav-item">
                            <a href="{{ route('rooms.index', ['status' => 'closed']) }}"
                               class="nav-link {{ request('status') === 'closed' ? 'active' : '' }}">
                                <i class="fas fa-fw fa-circle-stop text-warning"></i>
                                <span class="nav-link-text">Closed Rooms</span>
                            </a>
                        </li>

                        {{-- Banned Rooms --}}
                        <li class="nav-item">
                            <a href="{{ route('rooms.index', ['status' => 'banned']) }}"
                               class="nav-link {{ request('status') === 'banned' ? 'active' : '' }}">
                                <i class="fas fa-fw fa-ban text-danger"></i>
                                <span class="nav-link-text">Banned Rooms</span>
                            </a>
                        </li>

                    </ul>
                </div>
            </li>


            @php
                $isBadgeActive = Request::is('tags*') ||  
                                 Request::is('badges*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $isBadgeActive ? 'active' : '' }}"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#badgeCollapse"
                   aria-expanded="{{ $isBadgeActive ? 'true' : 'false' }}">
                    <i class="fas fa-fw fa-tags"></i> <!-- Changed from fa-store to fa-tags -->
                    <span class="nav-link-text">Tag & Badge</span>
                    <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
                </a>

                <div class="collapse {{ $isBadgeActive ? 'show' : '' }}" id="badgeCollapse">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('tags.index') }}"
                               class="nav-link {{ Request::is('tags*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-tag"></i> <!-- Perfect for Tag -->
                                <span class="nav-link-text">Tag</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('badges.index') }}"
                               class="nav-link {{ Request::is('badges*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-award"></i> <!-- Best for Badge -->
                                <span class="nav-link-text">Badge</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>


            @php
                $isGiftActive = Request::is('gift-categories*') || 
                                Request::is('gifts*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $isGiftActive ? 'active' : '' }}"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#giftCollapse"
                   aria-expanded="{{ $isGiftActive ? 'true' : 'false' }}">
                    <i class="fas fa-fw fa-gifts"></i>
                    <span class="nav-link-text">Gifts</span>
                    <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
                </a>

                <div class="collapse {{ $isGiftActive ? 'show' : '' }}" id="giftCollapse">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('gift-categories.index') }}"
                               class="nav-link {{ Request::is('gift-categories*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-layer-group"></i>
                                <span class="nav-link-text">Gift Category</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('gifts.index') }}"
                               class="nav-link {{ Request::is('gifts*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-gift"></i>
                                <span class="nav-link-text">Gift</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>



            @php
                $isStoreActive = Request::is('rides*') ||
                                 Request::is('themes*') ||  
                                Request::is('frames*');
            @endphp

           <li class="nav-item">
            <a class="nav-link {{ $isStoreActive ? 'active' : '' }}"
               href="#"
               data-bs-toggle="collapse"
               data-bs-target="#storeCollapse"
               aria-expanded="{{ $isStoreActive ? 'true' : 'false' }}">
                <i class="fas fa-fw fa-store"></i>
                <span class="nav-link-text">Store</span>
                <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
            </a>

            <div class="collapse {{ $isStoreActive ? 'show' : '' }}" id="storeCollapse">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('rides.index') }}"
                           class="nav-link {{ Request::is('rides*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-bicycle"></i> <!-- or fa-motorcycle for rides -->
                            <span class="nav-link-text">Ride</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('themes.index') }}"
                           class="nav-link {{ Request::is('themes*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-palette"></i> <!-- for themes/design -->
                            <span class="nav-link-text">Theme</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frames.index') }}"
                           class="nav-link {{ Request::is('frames*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-crop-alt"></i> <!-- or fa-square for frames -->
                            <span class="nav-link-text">Frame</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        @php
            $isReactionEffectsActive = Request::is('reactions*') || Request::is('beauty_effects*');
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ $isReactionEffectsActive ? 'active' : '' }}"
               href="#"
               data-bs-toggle="collapse"
               data-bs-target="#reactionEffectsCollapse"
               aria-expanded="{{ $isReactionEffectsActive ? 'true' : 'false' }}">
                <i class="fas fa-fw fa-smile-wink"></i> <!-- Combined icon for reactions & effects -->
                <span class="nav-link-text">Reaction & Effects</span>
                <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
            </a>

            <div class="collapse {{ $isReactionEffectsActive ? 'show' : '' }}" id="reactionEffectsCollapse">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('reactions.index') }}"
                           class="nav-link {{ Request::is('reactions*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-smile"></i> <!-- Clear representation of reactions -->
                            <span class="nav-link-text">Reaction</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('beauty_effects.index') }}"
                           class="nav-link {{ Request::is('beauty_effects*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-magic"></i> <!-- Perfect for beauty effects/filters -->
                            <span class="nav-link-text">Beauty Effect</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>


        @php
            $isGameActive = Request::is('games*');
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ $isGameActive ? 'active' : '' }}"
               href="#"
               data-bs-toggle="collapse"
               data-bs-target="#gameCollapse"
               aria-expanded="{{ $isGameActive ? 'true' : 'false' }}">
                <i class="fas fa-fw fa-gamepad"></i> <!-- Perfect for Game -->
                <span class="nav-link-text">Game</span>
                <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
            </a>

            <div class="collapse {{ $isGameActive ? 'show' : '' }}" id="gameCollapse">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('games.index') }}"
                           class="nav-link {{ Request::is('games*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-list-alt"></i> <!-- For Game list -->
                            <span class="nav-link-text">Game list</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#"
                           class="nav-link {{ Request::is('games*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-history"></i> <!-- Perfect for History -->
                            <span class="nav-link-text">Game History</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a href="{{ route('level-ups.index') }}"
               class="nav-link {{ Request::is('level-ups*') ? 'active' : '' }}">
                <i class="fas fa-fw fa-coins"></i> <!-- Coin plans -->
                <span class="nav-link-text">Level Up</span>
            </a>
        </li>


        <li class="nav-item">
            <a href="{{ route('unique-numbers.index') }}"
               class="nav-link {{ Request::is('unique-numbers*') ? 'active' : '' }}">
                <i class="fas fa-fw fa-id-card"></i>
                <span class="nav-link-text">Unique ID</span>
            </a>
        </li>
        
        
        <li class="nav-item">
            <a href="{{ route('elements.index') }}"
               class="nav-link {{ Request::is('elements*') ? 'active' : '' }}">
                <i class="fas fa-fw fa-music"></i> <!-- Coin plans -->
                <span class="nav-link-text">Sound & Animation</span>
            </a>
        </li>
        
        
        
        
        
        @php
            $isSpecialActive = Request::is('special-users*');
        @endphp

           <li class="nav-item">
            <a class="nav-link {{ $isSpecialActive ? 'active' : '' }}"
               href="#"
               data-bs-toggle="collapse"
               data-bs-target="#vipCollapse"
               aria-expanded="{{ $isSpecialActive ? 'true' : 'false' }}">
                <i class="fas fa-fw fa-store"></i>
                <span class="nav-link-text">VIP</span>
                <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
            </a>

            <div class="collapse {{ $isSpecialActive ? 'show' : '' }}" id="vipCollapse">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('special-users.index') }}"
                           class="nav-link {{ Request::is('special-users*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-bicycle"></i> <!-- or fa-motorcycle for special-users -->
                            <span class="nav-link-text">VIP List</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('special-users.create') }}"
                           class="nav-link {{ Request::is('special-users*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-palette"></i> <!-- for special-users-->
                            <span class="nav-link-text">VIP Add</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>




        @php
            $isPackageActive = Request::is('coin-plans*') || Request::is('coin-withdraws*');
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ $isPackageActive ? 'active' : '' }}"
               href="#"
               data-bs-toggle="collapse"
               data-bs-target="#packageCollapse"
               aria-expanded="{{ $isPackageActive ? 'true' : 'false' }}">
                <i class="fas fa-fw fa-box-open"></i> <!-- Package icon -->
                <span class="nav-link-text">Packages</span>
                <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
            </a>

            <div class="collapse {{ $isPackageActive ? 'show' : '' }}" id="packageCollapse">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('coin-plans.index') }}"
                           class="nav-link {{ Request::is('coin-plans*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-coins"></i> <!-- Coin plans -->
                            <span class="nav-link-text">Coin Plans</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('coin-withdraws.index') }}"
                           class="nav-link {{ Request::is('coin-withdraws*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-coins"></i> <!-- Coin plans -->
                            <span class="nav-link-text">Coin withdraws Plans</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        
        <li class="nav-item">
            <a href="{{ route('admin.support.edit') }}"
               class="nav-link {{ Request::is('support*') ? 'active' : '' }}">
                <i class="fas fa-fw fa-headset"></i>
                <span class="nav-link-text">Support</span>
            </a>
        </li>


        @php
            $isFinanceActive = Request::is('payment_methods*') ||
                               Request::is('payouts*');
        @endphp

        <li class="nav-item">
            <a class="nav-link {{ $isFinanceActive ? 'active' : '' }}"
               href="#"
               data-bs-toggle="collapse"
               data-bs-target="#financeCollapse"
               aria-expanded="{{ $isFinanceActive ? 'true' : 'false' }}">
                  <i class="fas fa-fw fa-coins"></i>
                <span class="nav-link-text">Finance</span>
                <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
            </a>

            <div class="collapse {{ $isFinanceActive ? 'show' : '' }}" id="financeCollapse">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('payment_methods.index') }}"
                           class="nav-link {{ Request::is('payment_methods*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-coins"></i> <!-- Coin plans -->
                            <span class="nav-link-text">Payment Methods</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="{{ route('admin.payouts.index') }}"
                           class="nav-link {{ Request::is('payouts*') ? 'active' : '' }}">
                            <i class="fas fa-fw fa-coins"></i> <!-- Coin plans -->
                            <span class="nav-link-text">Payouts Request</span>
                        </a>
                    </li>

                    
                </ul>
            </div>
        </li>






            @php
                $isUserManagementActive = Request::is('roles*') || 
                                          Request::is('permissions*') || 
                                          Request::is('role_user*') ||
                                          Request::is('role-permissions*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $isUserManagementActive ? 'active' : 'collapsed' }}"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#roleUserCollapse"
                   aria-expanded="{{ $isUserManagementActive ? 'true' : 'false' }}">
                    <i class="fas fa-fw fa-user-gear"></i>
                    <span class="nav-link-text">User Management</span>
                    <i class="fas fa-fw fa-angle-down angle-down ms-auto"></i>
                </a>

                <div class="collapse {{ $isUserManagementActive ? 'show' : '' }}" id="roleUserCollapse">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('roles.index') }}" class="nav-link {{ Request::is('roles*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-id-card"></i>
                                <span class="nav-link-text">Roles</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('permissions.index') }}" class="nav-link {{ Request::is('permissions*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-user-lock"></i>
                                <span class="nav-link-text">Permissions</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('role_user.index') }}" class="nav-link {{ Request::is('role_user*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-user-group"></i>
                                <span class="nav-link-text">Users</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('role-permissions.create') }}" class="nav-link {{ Request::is('role-permissions*') ? 'active' : '' }}">
                                <i class="fas fa-fw fa-key"></i>
                                <span class="nav-link-text">Assign Permission</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</div>

<style>
/* Enhanced Active State Styling */
.nav-link.active {
    background-color: rgba(0, 0, 0, 0.1); /* Darker background */
    color: #4e73df !important; /* Light gray text */
    font-weight: 600;
    border-left: 3px solid #4e73df;
    padding-left: calc(1rem - 3px);
}

.nav-link.active i {
    color: #4e73df;
}

/* Nested navigation active state */
.nested-nav .nav-link.active {
    background-color: rgba(0, 0, 0, 0.08); /* Darker background */
    border-left: 3px solid #36b9cc;
    padding-left: calc(2rem - 3px);
}

.nested-nav .nav-link.active i {
    color: #36b9cc;
}

/* Hover effect for nav links */
.nav-link:hover {
    background-color: rgba(0, 0, 0, 0.05); /* Darker hover background */
    color: #4e73df; /* Light gray text */
    transition: all 0.3s ease;
}

/* Collapsed menu indicator */
.nav-link.collapsed .angle-down {
    transform: rotate(0deg);
    transition: transform 0.3s ease;
}

.nav-link:not(.collapsed) .angle-down {
    transform: rotate(180deg);
    transition: transform 0.3s ease;
}

/* Parent menu active when child is active */
.collapse.show > .nav .nav-link.active {
    margin-left: 0.5rem;
}
</style>