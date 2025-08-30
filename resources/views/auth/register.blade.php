




<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
    <title>Courier Atlantic </title>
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
	<!-- <link rel="icon" href="admin/dist/assets/images/favicon.ico" type="image/x-icon"> -->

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
                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('register') }}">
            @csrf

					<div class="card-body">
						<h4 class="mb-3 f-w-400"> Admin Signup</h4>
						<hr>
						<div class="form-group mb-3">
							<input type="text" class="form-control" name="name" id="name"  placeholder="Name" :value="old('name')" required autofocus autocomplete="name">
						</div>
						<div class="form-group mb-3">
							<input type="text" class="form-control" id="email" placeholder="Email address" type="email" name="email" :value="old('email')" required autocomplete="username">
						</div>
						<div class="form-group mb-4">
							<input type="password" class="form-control" id="Password" placeholder="Password" type="password" name="password" required autocomplete="new-password">
						</div>
						<div class="form-group mb-4">
							<input type="password" class="form-control" id="password_confirmation" id="Password" placeholder="Confirm Password" type="password" name="password_confirmation" required autocomplete="new-password">
						</div>
						<!-- <div class="custom-control custom-checkbox text-left mb-4 mt-2">
							<input type="checkbox" class="custom-control-input" id="customCheck1">
							<label class="custom-control-label" for="customCheck1">Save credentials.</label>
						</div> -->
						<button style="background-color:#ec5007;color:white;" class="btn btn-block  mb-4">Signin</button>
                        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
						<hr>
						<!-- <p class="mb-2 text-muted">Forgot password? <a href="auth-reset-password.html" class="f-w-400">Reset</a></p> -->
						<!-- <p class="mb-0 text-muted">Don’t have an account? <a href="auth-signup.html" class="f-w-400">Signup</a></p> -->
					</div>
                     </form>
				</div>
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />

                            <div class="ml-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif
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
