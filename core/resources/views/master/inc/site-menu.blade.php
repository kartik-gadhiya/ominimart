@php
    $links = json_decode($menus->menus, true);
    $categories = App\Models\Category::with('subcategory')->whereStatus(1)->orderby('serial','asc')->take(8)->get();
@endphp

<nav class="site-menu">
    <ul>
        @foreach ($links as $link)
            @php
                $href = Helper::getHref($link); 
            @endphp

            @if (!array_key_exists("children",$link))
                {{-- Check if this is the Shop menu item --}}
                @if($link["text"] == "Shop")
                    <li class="t-h-dropdown shop-dropdown @if($href == URL::current() ) active  @endif">
                        <a class="main-link" href="{{ $link["href"] == null ? $href : $link["href"] }}" target="{{$link["target"]}}">
                            {{$link["text"]}}<i class="icon-chevron-down"></i>
                        </a>

                        {{-- Category dropdown menu --}}
                        {{-- <div class="t-h-dropdown-menu">
                            @foreach ($categories as $pcategory)
                                <a class="@if(request('category') == $pcategory->slug) active @endif" href="{{route('front.catalog').'?category='.$pcategory->slug}}">
                                    <i class="icon-chevron-right pr-2"></i>
                                    {{$pcategory->name}}
                                    @if ($pcategory->subcategory->count() > 0)
                                        <i class="icon-chevron-down float-right mt-1"></i>
                                    @endif
                                </a>
                                
                                @if ($pcategory->subcategory->count() > 0)
                                    <div class="subcategory-dropdown">
                                        @foreach ($pcategory->subcategory as $scategory)
                                            <a class="@if(request('subcategory') == $scategory->slug) active @endif" href="{{route('front.catalog').'?subcategory='.$scategory->slug}}">
                                                <i class="icon-chevron-right pr-2"></i>
                                                {{$scategory->name}}
                                                @if ($scategory->childcategory->count() > 0)
                                                    <i class="icon-chevron-down float-right mt-1"></i>
                                                @endif
                                            </a>
                                            
                                            @if ($scategory->childcategory->count() > 0)
                                                <div class="childcategory-dropdown">
                                                    @foreach ($scategory->childcategory as $childcategory)
                                                        <a class="@if(request('childcategory') == $childcategory->slug) active @endif" href="{{route('front.catalog').'?childcategory='.$childcategory->slug}}">
                                                            <i class="icon-chevron-right pr-2"></i>
                                                            {{$childcategory->name}}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            @endforeach
                            
                            <a href="{{route('front.catalog')}}">
                                <i class="icon-chevron-right pr-2"></i>
                                {{ __('All Categories')}}
                            </a>
                        </div> --}}
                        <div class="t-h-dropdown-menu">
                            @foreach ($categories->sortBy(function($item) {
                                return $item->name == 'Perfumes' ? 0 : ($item->name == 'Jewelry' ? 1 : 2);
                            }) as $pcategory)
                                <a class="@if(request('category') == $pcategory->slug) active @endif"
                                href="{{ route('front.catalog').'?category='.$pcategory->slug }}">
                                    <i class="icon-chevron-right pr-2"></i>
                                    {{ $pcategory->name }}
                                    @if ($pcategory->subcategory->count() > 0 && $pcategory->name !== 'Jewelry')
                                        <i class="icon-chevron-down float-right mt-1"></i>
                                    @endif
                                </a>

                                {{-- Subcategories --}}
                                @if ($pcategory->subcategory->count() > 0 && $pcategory->name !== 'Jewelry')
                                    <div class="subcategory-dropdown">
                                        @foreach ($pcategory->subcategory as $scategory)
                                            <a class="@if(request('subcategory') == $scategory->slug) active @endif"
                                            href="{{ route('front.catalog').'?subcategory='.$scategory->slug }}">
                                                <i class="icon-chevron-right pr-2"></i>
                                                {{ $scategory->name }}
                                                {{-- @if ($scategory->childcategory->count() > 0)
                                                    <i class="icon-chevron-down float-right mt-1"></i>
                                                @endif --}}
                                            </a>

                                            {{-- Child categories --}}
                                            {{-- @if ($scategory->childcategory->count() > 0)
                                                <div class="childcategory-dropdown">
                                                    @foreach ($scategory->childcategory as $childcategory)
                                                        <a class="@if(request('childcategory') == $childcategory->slug) active @endif"
                                                        href="{{ route('front.catalog').'?childcategory='.$childcategory->slug }}">
                                                            <i class="icon-chevron-right pr-2"></i>
                                                            {{ $childcategory->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif --}}
                                        @endforeach
                                    </div>
                                @endif
                            @endforeach

                            {{-- View all categories link --}}
                            <a href="{{ route('front.catalog') }}">
                                <i class="icon-chevron-right pr-2"></i>
                                {{ __('All Categories') }}
                            </a>
                        </div>

                    </li>
                @else
                    {{-- Regular menu items without children --}}
                    <li class="@if($href == URL::current() ) active  @endif">
                        <a href="{{ $link["href"] == null ? $href : $link["href"] }}" target="{{$link["target"]}}">{{$link["text"]}}</a>
                    </li>
                @endif
            @else
                {{-- Menu items with children (existing dropdown functionality) --}}
                <li class="t-h-dropdown">
                    <a class="main-link" href="{{$href}}" target="{{$link["target"]}}">{{$link["text"]}}<i class="icon-chevron-down"></i></a>

                    <div class="t-h-dropdown-menu">
                        @foreach ($link["children"] as $level2)
                            @php
                                $l2Href = Helper::getHref($level2);
                            @endphp
                            
                            <a class="@if($l2Href == URL::current() ) active  @endif" href="{{$l2Href}}" target="{{$level2["target"]}}">
                                <i class="icon-chevron-right pr-2"></i>
                                {{$level2["text"]}}
                            </a>
                        @endforeach
                    </div>
                </li>
            @endif
        @endforeach
    </ul>
</nav>