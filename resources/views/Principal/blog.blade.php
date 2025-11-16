@extends('Layouts.master')

@section('content')

    <!--==============================
    Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper" data-bg-src="assets/img/breadcrumb/blog.jpeg">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">
                    <span>Articles</span> <br>
                    <p class="text-white mt-4">Make Reservation, Make Memories!</p>
                </h1>
                <div class="breadcumb-menu-wrap">
                    <ul class="breadcumb-menu">
                        <li>Articles</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!--==============================
    Blog Area
    ==============================-->
    <section class="space blog-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    @foreach($myblogs as $blog)
                        <div class="vs-blog blog-single">
                            <!-- Blog Title and Meta Info -->
                            <div class="blog-content">
                                <h2 class="blog-title h3">{{ $blog->title }}</h2>
                                <div class="blog-meta mb-3">
                                    <a><i class="fas fa-user"></i> {{ $blog->author_id }}</a>
                                    <a><i class="fas fa-tag"></i> {{ $blog->slug_title }}</a>
                                    <a class="blog-date"><i class="fas fa-calendar-alt"></i> {{ $blog->date }}</a>
                                </div>
                            </div>

                            <!-- Blog Image -->
                            <div class="blog-img">
                                <img src="{{asset('assets/img/breadcrumb/ForumInternational.webp')}}" alt="Blog Image">
                            </div>

                            <!-- Blog Description -->
                            <div class="blog-inner">
                                <p class="text">{{ $blog->little_description  }}</p>

                                <!-- Read More Button -->
                                <div class="col-md-auto text-xl-end" id="btnreadmore">
                                    <span class="share-links-title">
                                        <a href="{{ route('blog.show', $blog->id) }}" class="vs-btn">
                                            Read More<i class="far fa-arrow-right"></i>
                                        </a>
                                    </span>

                                    <!-- Social Links -->
                                    <ul class="social-links">
                                        <li><a href="https://www.facebook.com/FenipIndustrie/"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="https://www.linkedin.com/company/fenip/"><i class="fab fa-linkedin-in"></i></a></li>
                                        <li><a href="https://fenip.com/"><i class="fa fa-globe"></i></a></li>
                                        <li>share</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Sidebar Area -->
                <div class="col-lg-4">
                  
                   

                    <!-- Recent Posts Widget -->
                    <div class="widget widget-postes">
                        <h3 class="widget_title">Recent Posts</h3>
                        <div class="recent-post-wrap">
                            <div class="recent-post">
                                <div class="media-img">
                                    <a><img src="assets/img/team/IMG9.png" alt="Blog Image"></a>
                                </div>
                                <div class="media-body">
                                    <h4 class="post-title"><a>Lorem ipsum dolor sit amet...</a></h4>
                                    <div class="recent-post-meta">
                                        <a><i class="fal fa-calendar-alt"></i>July 15, 2022</a>
                                    </div>
                                </div>
                            </div>

                            <div class="recent-post">
                                <div class="media-img">
                                    <a><img src="assets/img/team/IMG8.png" alt="Blog Image"></a>
                                </div>
                                <div class="media-body">
                                    <h4 class="post-title"><a>Ut enim ad minim veniam...</a></h4>
                                    <div class="recent-post-meta">
                                        <a><i class="fal fa-calendar-alt"></i>July 15, 2022</a>
                                    </div>
                                </div>
                            </div>

                            <div class="recent-post">
                                <div class="media-img">
                                    <a><img src="assets/img/team/IMG7.png" alt="Blog Image"></a>
                                </div>
                                <div class="media-body">
                                    <h4 class="post-title"><a>Duis aute irure dolor...</a></h4>
                                    <div class="recent-post-meta">
                                        <a><i class="fal fa-calendar-alt"></i>July 15, 2022</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget widget_tag_cloud">
                        <div class="tagcloud">
                        <img src="{{asset('assets/img/logo-seafood4africa.png')}}" alt="">
                        
                        </div>
                    </div>

                    <!-- Tag Cloud Widget -->
                    <div class="widget widget_tag_cloud">
                        <h3 class="widget_title">Tags</h3>
                        <div class="tagcloud">
                            <a>Hooks</a>
                            <a>Reels</a>
                            <a>Fishing Baits</a>
                            <a>Fishing</a>
                            <a>Hunting</a>
                            <a>Fish</a>
                            <a>Fishing Rod</a>
                            <a>Nature</a>
                            <a>Fun</a>
                        </div>
                    </div>

                    <!-- Social Media Links -->
                    <div class="widget">
                        <h3 class="widget_title">Never Miss News</h3>
                        <ul class="social-links style2">
                            <li><a href="https://www.facebook.com/FenipIndustrie/"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/fenip/"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="https://fenip.com/"><i class="fa fa-globe"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
