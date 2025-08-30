


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<title>Corperate Cargo </title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link style="border-radius:50%" href="shipping/img/logo.png" rel="icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="description" content="" />
	<meta name="keywords" content="">
	<meta name="author" content="Phoenixcoded" />
	<!-- Favicon icon -->

	<!-- vendor css -->
	<link rel="stylesheet" href="admin/dist/assets/css/style.css">
	
	


</head>

<!-- [ auth-signin ] start -->
<div class="auth-wrapper">
	<div class="auth-content text-center">
		<img style="width:20%;border-radius:50%;" src="admin/dist/assets/images/logo.png" alt="" class="img-fluid mb-4">
		<div class="card borderless">
			<div class="row align-items-center ">
				<div class="col-md-12">
                @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif
        <x-validation-errors class="mb-4" />
        <form method="POST" action="{{ route('login') }}">
            @csrf
					<div class="card-body">
						<h4 class="mb-3 f-w-400">Admin Signin</h4>
						<hr>

						<div class="form-group mb-3" >
							<input type="email" name="email" :value="old('email')" required autofocus autocomplete="username" class="form-control" id="Email" placeholder="Email address">
						</div>
						<div class="form-group mb-4" >
							<input type="password" type="password" name="password" required autocomplete="current-password"  class="form-control" id="Password" placeholder="Password">
						</div>
						<div class="custom-control custom-checkbox text-left mb-4 mt-2">
							<input type="checkbox" class="custom-control-input" id="customCheck1">
							<label class="custom-control-label" for="customCheck1">{{ __('Remember me') }}</label>
						</div>
						<button style="background-color:#ec5007;color:white;" class="btn btn-block  mb-4">Signin</button>
                        @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        <!-- {{ __('Forgot your password?') }} -->
                    </a>
                @endif
						<hr>
						<!-- <p class="mb-2 text-muted">Forgot password? <a href="auth-reset-password.html" class="f-w-400">Reset</a></p> -->
						<p class="mb-0 text-muted">Don’t have an account? <a href="{{ route('register') }}" class="f-w-400">Signup</a></p>
					</div>
                    </form>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- [ auth-signin ] end -->

<!-- Required Js -->
<script src="admin/dist/assets/js/vendor-all.min.js"></script>
<script src="admin/dist/assets/js/plugins/bootstrap.min.js"></script>

<!-- <script src="assets/js/pcoded.min.js"></script> -->



</body>

</html>
