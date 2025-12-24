



       <nav class="main-menu navbar-expand-md navbar-light">
            <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                <ul class="navigation">
                    @if (isset($menus) && count($menus) > 0)
                        @foreach ($menus as $menu)
                            @if ($menu->segment == '/home' || $menu->segment == '/')
                                <li class="{{ in_array(request()->path(), ['/', 'home']) ? 'current' : '' }} ">
                                    <a href="{{Path::AppUrl('/')}}"> {{ $menu->name  }} </a>
                                </li>
                            @elseif($menu->segment == '/products')
                                <li class="dropdown"><a href="{{ $menu->link }}">{{ $menu->name  }}</a>
                                    <ul>
                                        @foreach ($headerProducts as $menuProduct)
                                            <li><a href="{{ $menuProduct->link }}">{{ $menuProduct->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                            @elseif($menu->segment == 'services')
                                <li class="dropdown"><a href="{{ $menu->link }}">{{ $menu->name  }}</a>
                                    <ul>
                                        @foreach ($headerServices as $menuService)
                                            <li><a href="{{ $menuService->link }}">{{ $menuService->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li class="{{ request()->path() === $menu->segment ? 'current' : '' }}">
                                    <a href="{{ $menu->link }}"> {{ $menu->name  }} </a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                </ul>
            </div>
        </nav>