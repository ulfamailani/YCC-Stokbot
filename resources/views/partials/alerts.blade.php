@if (session('ok'))<div class="alert ok" role="status" data-dismiss>{{ session('ok') }}</div>@endif
@if (session('err'))<div class="alert err" role="alert">{{ session('err') }}</div>@endif
@if ($errors->any())<div class="alert err" role="alert">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
