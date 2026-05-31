@extends('index')
@section('banner')	

<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">

    <!-- INDICATORS -->
    <ol class="carousel-indicators">
        @php 
        $slides = json_decode(df7 ?? '[]', true);
        $slideNum = 0; 
        @endphp
        @for($i = 0; $i < count($slides); $i += 3)
            @php
                $active = $slideNum == 0 ? 'active' : '';
            @endphp
            <li data-target="#carouselExampleIndicators" data-slide-to="{{ $slideNum }}" class="{{ $active }}"></li>
            @php $slideNum++; @endphp
        @endfor
    </ol>

    <!-- SLIDER ITEMS -->
    <div class="carousel-inner">
        @php $slideNum = 0; @endphp

        @for($i = 0; $i < count($slides); $i += 3)
            @php
                $url = $slides[$i] ?? '#';
                $image = $slides[$i+1] ?? '/template/admin/image/noimage.jpg';
                $content = $slides[$i+2] ?? '';

                $active = $slideNum == 0 ? 'active' : '';
            @endphp

            <div class="carousel-item {{ $active }}">
                
                <img src="{{ env('APP_URL') . $image }}" 
                     class="d-block w-100 carousel-img-custom" 
                     alt="Slide {{ $slideNum + 1 }}">

                <!-- Vùng content -->
               
                    {!! $content !!}

                   
                
            </div>

            @php $slideNum++; @endphp
        @endfor
    </div>

    <!-- BUTTON NEXT / PREV -->
    <button class="carousel-control-prev" type="button" data-target="#carouselExampleIndicators" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="sr-only">Previous</span>
    </button>

    <button class="carousel-control-next" type="button" data-target="#carouselExampleIndicators" data-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="sr-only">Next</span>
    </button>

</div>

@endsection
@section('content')
<div class="section_1">
    @foreach($categories as $category)
        {{-- Phần tiêu đề danh mục và link Xem thêm --}}
        
        <h2 class="title_h1 color-blue h4 mb-4 text-center px-3 ">{{ $category->Name }}</h2>
        {{-- Danh sách 6 bài viết của danh mục đó --}}
        <div class="row">
            @foreach($category->posts as $v)
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    {!! \App\Helpers\Helper::template_tintuc($v) !!}
                </div>
            @endforeach
        </div>
        <a href="{{$category->Slug}}" class="btn btn-outline-primary mx-auto d-table mb-5 btn-sm custom-load-more">En savoir plus</a>
    @endforeach
</div>
@endsection
