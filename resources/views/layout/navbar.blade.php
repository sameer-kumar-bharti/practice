<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
		  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		  </button>
		  <!-- <a class="navbar-brand" href="#">Navbar</a> -->
		  <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
			<ul class="navbar-nav mr-auto mt-2 mt-lg-0">
			  <li class="nav-item active">
				<a class="nav-link" href="{{url('/')}}">Home <span class="sr-only">(current)</span></a>
			  </li>
              @if(\Session::has('userlogin'))
			   <li class="nav-item active">
				<a class="nav-link" href="{{url('dashboard')}}">Dashboard </span></a>
			  </li>
              @endif
              @if(\Session::has('userlogin'))
			  <li class="nav-item active">
				<a class="nav-link signin" href="{{url('logout')}}" >Logout</a>
			  </li>
              @else
              <li class="nav-item active">
				<a class="nav-link signin" href="{{url('login')}}" >Sign in</a>
			  </li>
              @endif
			</ul>
			<form action="{{url('/')}}" class="form-inline my-2 my-lg-0">
			  <input class="form-control mr-sm-2" type="search" placeholder="Search" name="search" aria-label="Search">
			  <button class="btn btn-success my-2 my-sm-0" type="submit">Search</button>
			</form>
		  </div>
		</nav>