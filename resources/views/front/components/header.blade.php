<nav style="background-color: rgb(30, 21, 21);">
	<div class="container">
		<a class="navbar-brand" href="{{ route('front.home') }}">Start Bootstrap</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
		<div  id="navbarSupportedContent">
			<ul style="display: flex; gap: 100px;">
				<li class="nav-item"><a class="nav-link" href="{{ route('front.home') }}">Home</a></li>
				<li class="nav-item"><a class="nav-link" href="{{ route('front.about') }}">About</a></li>
				<li class="nav-item"><a class="nav-link" href="{{ route('front.support') }}">Contact Support</a></li>
				<li class="nav-item"><a class="nav-link active" aria-current="page" href="{{route('front.posts.index')}}">Posts</a></li>
			</ul>
		</div>
	</div>
</nav>

<style>
    .nav-link {
        color: white;
    }

    li {
        
    }
</style>

<!-- nav: class="navbar navbar-expand-lg navbar-dark bg-dark"  div : class="collapse navbar-collapse" ul:  class="navbar-nav ms-auto mb-2 mb-lg-0"