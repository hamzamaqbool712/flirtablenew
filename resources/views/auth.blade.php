@extends('layout')
@section('content')
<div class="login"><div><h1>Stories that<br>bring us closer.</h1><p>A welcoming space for adults to read, share, and connect through real, engaging stories.</p><img srcset="/photos/books-sm.webp 320w, /photos/books.webp 593w" sizes="40vw" src="/photos/books.webp" alt=""></div>
<form class="box stack" method="post" action="/{{ $mode }}">@csrf
<div class="center"><a class="brand" href="/"><i data-lucide="feather"></i> VibeStories</a><h2>{{ $title }}</h2><p>Log in to your account or create a new one to<br> join the VibeStories community.</p></div>
<div class="tabs blush"><a class="{{ $mode=='login'?'btn':'' }}" href="/login">Login</a><a class="{{ $mode=='register'?'btn':'' }}" href="/register">Create account</a></div>
@if($mode=='register')<label>Display name<input name="name" value="{{ old('name') }}" required></label>@endif
<input type="hidden" name="token" value="{{ $token??'' }}">
<label>Email address<input name="email" type="email" placeholder="Enter your email" value="{{ old('email',request('email')) }}" required></label>
@if($mode!='forgot-password')<label class="relative">Password<input name="password" type="password" placeholder="Enter your password" required><button id="eye" type="button" class="absolute bottom-3 right-4" aria-label="Show password"><i data-lucide="eye"></i></button></label>@endif
@if(in_array($mode,['register','reset-password']))<label>Confirm password<input name="password_confirmation" type="password" required></label>@endif
@if($mode=='login')<div class="row"><label><input type="checkbox" name="remember"> Remember me</label><a href="/forgot-password">Forgot password?</a></div>@endif
<button class="btn">{{ $mode=='forgot-password'?'Send reset link':'Continue' }}</button>
@if(in_array($mode,['login','register']))
<div class="center text-sm">Or continue with</div><button type="button" class="outlineBtn" data-modal="google"><b class="text-blue-600">G</b> Continue with Google</button>
<label class="row blush box">I confirm that I am 18 years or older.<input type="checkbox" class="switch" name="adult" required></label>
@endif
<small class="center">By continuing, you agree to our <a href="/info/privacy">Privacy Policy</a> and <a href="/info/terms">Terms of Service</a>.</small></form></div>
<dialog id="google"><form method="dialog"><h3>Google login isn’t connected yet.</h3><button class="btn mt-4">Use email</button></form></dialog>
@endsection
