@extends('themes.default.common.master')
@section('title', $data->post_title)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->page_thumbnail)
@section('content')

<!-- banner -->
@if($data->banner)
    <section
        class="uk-cover-container uk-position-relative uk-flex uk-flex-middle uk-background-norepeat uk-background-cover uk-background-top-center"
        uk-parallax="bgx: 80, 80 ;bgy: -50, -200" style="background:url({{asset('uploads/original/' . $data->banner)}});">
@else
        <section class="bg-primary uk-position-relative uk-flex uk-flex-middle uk-text-center"
            uk-height-viewport="expand: true; min-height: 150;" uk-img uk-parallax="bgx: -80,-80;bgy: -0, 0"
            style="background: var(--bg-primary); background-size: cover; background-repeat: no-repeat;">
    @endif
        <div class="uk-overlay-primary uk-position-cover"></div>
        <div class="uk-home-banner uk-width-1-1 uk-position-z-index">
            <div class="uk-container uk-position-relative uk-flex-middle uk-flex"
                uk-height-viewport="expand: true; min-height: 550;">
                <div class="uk-width-1-1@l uk-width-1-1"
                    uk-scrollspy="cls: uk-animation-slide-top-small; target:h1, p, a; delay: 100; repeat: false;">
                    <h1 class="uk-text-bold uk-h4 text-white uk-margin-remove">
                        {{$pos_type->post_type}}
                        <i class="fa fa-angle-right uk-margin-left uk-margin-right"></i>
                        <a href="#">{{$data_child->post_title}}</a>
                    </h1>
                    <h1 class="uk-text-bold text-white uk-margin-small">{{$data->post_title}}</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- end banner -->

    <!-- main section -->
    <section class="uk-section bg-white">
        <div class="uk-container">

            {{-- ✅ Grid contains ONLY the main content + sidebar --}}
            <div class="uk-grid-large" uk-grid>

                {{-- Main content column --}}
                <div class="uk-width-expand@s">
                    {!! $data->post_content !!}
                </div>

                {{-- Sticky sidebar column --}}
                <div class="uk-width-1-3@s">
                    <div id="uk-stop-sticky">
                        <div style="z-index: 1;" uk-sticky="media: @m; offset: 150; bottom: #uk-stop-sticky;">
                            <div class="bg-white uk-box-shadow-medium">

                                @if($related->count() > 0)
                                    <div class="uk-margin-medium-bottom">
                                        <div class="bg-primary uk-padding-small">
                                            <h1 class="uk-h5 uk-margin-remove text-white uk-text-bold">Related Programs</h1>
                                        </div>
                                        <ul class="uk-list uk-list-striped uk-margin-remove-top">
                                            @foreach($related as $value)
                                                <li>
                                                    <h3 class="uk-h5 uk-text-bold uk-margin-remove">
                                                        <a
                                                            href="{{url(strtolower($data_child->uri) . '/' . geturl($value->uri))}}">
                                                            {{$value->post_title}}
                                                        </a>
                                                    </h3>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if($documents->count() > 0)
                                    <div>
                                        <div class="bg-primary uk-padding-small">
                                            <h1 class="uk-h5 uk-margin-remove text-white uk-text-bold">Related Documents
                                            </h1>
                                        </div>
                                        <ul class="uk-list uk-list-striped uk-margin-remove-top">
                                            @foreach($documents as $value)
                                                <li>
                                                    <h3 class="uk-h5 uk-text-bold uk-margin-remove">
                                                        <a href="{{asset('uploads/doc/' . $value->document)}}" target="_blank">
                                                            {{$value->title}}
                                                        </a>
                                                    </h3>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- ✅ Grid ends here, BEFORE related resources --}}

            {{-- ✅ Related resources is OUTSIDE the grid, full width below both columns --}}
            @if($resources_posts->count() > 0)
                <div class="uk-section-small" style="background: #f4f7fb; margin: 0 -40px; padding: 40px 40px;">

                    {{-- Heading --}}
                    <h2 class="uk-h3 uk-text-bold uk-margin-medium-bottom" style="color: var(--bg-primary);">Related
                        Resources</h2>

                    <ul class="uk-grid-medium uk-child-width-1-3@l uk-child-width-1-3@m uk-child-width-1-2@s"
                        uk-height-match="target:.uk-card-default" uk-grid
                        uk-scrollspy="cls: uk-animation-slide-left-small; target:div; delay: 20; repeat: false;">
                        @foreach($resources_posts->take(3) as $value)
                            <li>
                                <div>
                                    <div class="bg-white uk-box-shadow-small">
                                        <a href="{{ url(geturl($value['uri'], $value['page_key'])) }}">
                                            <div class="uk-media-250 uk-position-relative">
                                                @if($value->page_thumbnail)
                                                    <img src="{{asset('uploads/original/' . $value->page_thumbnail)}}">
                                                @else
                                                    <img src="{{asset('images/default.png')}}">
                                                @endif
                                            </div>
                                            <div class="uk-card uk-card-default uk-card-body">
                                                <h1 class="uk-h4 uk-text-bold uk-margin-remove">{{$value->post_title}}</h1>
                                                <span
                                                    class="uk-text-muted uk-margin uk-text-small">{{$value->associated_title}}</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </section>
    <!-- end section -->
    @stop
