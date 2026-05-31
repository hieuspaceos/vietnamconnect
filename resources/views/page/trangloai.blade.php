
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
	
	<div class="row">
		{{-- @include('blocks.breadcrumb-trangloai') --}}
	</div>
	<?php
			if(count($sub_cate)==0)
			{
				echo '<h1 class="title_h1 h3 text-center mb-3 color-blue">'.$terms->Name.'</h1>';
				echo $terms->Content;
				echo '<div class="row">';
				foreach($posts as $v)
				{
					echo '<div class="col-12 col-md-6 col-lg-4 mb-4">';
					echo \App\Helpers\Helper::template_tintuc($v);
					echo '</div>';
				}
				echo '</div>';


				echo '<div class="d-flex justify-content-center mt-5">
				    '.$posts->links().'
				</div>';
			}
			else
			{
				echo '<h1 class="title_h1 h3 text-center mb-3 color-blue">'.$terms->Name.'</h1>';
				echo $terms->Content;
				echo '<div class="row">';
				foreach($posts as $v)
				{
					echo '<div class="col-12 col-md-6 col-lg-4 mb-4">';
					echo \App\Helpers\Helper::template_tintuc($v);
					echo '</div>';
				}
				echo '</div>';


				echo '<div class="d-flex justify-content-center mt-5">
				    '.$posts->links().'
				</div>';
				foreach($sub_cate as $v)
				{
					echo '<div class="list-posts" data-id="'.$v->id.'" data-name="'.$v->Name.'"></div>';
				}
				// foreach($sub_cate as $v)
				// {
				// 	$kqs = \App\Models\Posts::Wherehas('Terms',function($query) use($v){
                //     	$query->where("id",$v["id"]);
            	// 	})->where('Post_Status',1)->orderByDesc('created_at')->paginate(12);
            	// 	//dd($post);
            	// 	if(count($kqs) > 0)
            	// 	{
	            // 		echo '<h2 class="title_h1 text-center mb-3">'.$v->Name.'</h2>';
	            // 		foreach ($kqs as $kq) {
	            // 			echo '<div class="col-12 col-md-6 col-lg-4 mb-4">';
				// 			echo \App\Helpers\Helper::template_tintuc($kq);
				// 			echo '</div>';
	            // 		}
            	// 	}
				// }
			}
			?>
		
	
</div>
	
@endsection
@section('css')
<style type="text/css">
	
</style>
@endsection
@push('js')
<script>
document.addEventListener('DOMContentLoaded', async function() {
    const listEls = $(".list-posts").toArray();

    // chạy tuần tự từng phần tử
    for (const el of listEls) {
        const $el = $(el);
        const id = $el.data("id");
        const name = $el.data("name");
        await fetchPosts($el, id, name, 1);
    }
});

async function fetchPosts($container, id, name, page = 1) {
    try {
        const res = await fetch(`/ajax/load-posts?cate=${id}&name=${encodeURIComponent(name)}&page=${page}`);
        const data = await res.json();

        if (page === 1) {
            // lần đầu load
            $container.html(data.html);
        } else {
            // append thêm
            $container.find('.load-more').remove();
            $container.append(data.html);
        }

        if (data.hasMore) {
            const $btn = $(`<div class="col-12 text-center load-more my-3">
                <button class="btn btn-outline-primary btn-sm custom-load-more"><?=df119?></button>
            </div>`);
            $container.append($btn);

            $btn.find('button').on('click', function() {
                fetchPosts($container, id, name, data.nextPage);
            });
        }

    } catch (err) {
        console.error(err);
    }
}

</script>
@endpush