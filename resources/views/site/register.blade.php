@extends('layouts.site', ['title' => __('Register your company')])

@section('content')
<section class="site-section">
    <div class="site-wrap site-narrow">
        <h1 class="site-title">{{ __('Register your company') }}</h1>
        <p class="site-lead">{{ __('Fill in the form. Our team checks the request; once it is approved, your system is opened at your own address.') }}</p>

        <form method="POST" action="{{ route('site.register.store') }}" class="card">
            @csrf
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ __('Please correct the boxes marked below.') }}</div>
                @endif
                <div class="site-trap" aria-hidden="true"><label for="website">Website</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>

                <h2 class="site-form-head">{{ __('The company') }}</h2>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="name">{{ __('Name of the company') }} <span class="req">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" maxlength="150" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="name_local">{{ __('Name in Dari or Pashto') }}</label>
                        <input type="text" class="form-control" id="name_local" name="name_local" value="{{ old('name_local') }}" maxlength="150" dir="rtl">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="slug">{{ __('Web address of your company (subdomain)') }} <span class="req">*</span></label>
                        <div class="input-group" dir="ltr">
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug') }}" maxlength="40" required autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="url" pattern="[a-z][a-z0-9\-]{2,39}" placeholder="{{ __('yoursarafi') }}" aria-describedby="slugHelp slugState"
                                data-check="{{ route('site.check') }}" data-free="{{ __('This address is free.') }}" data-taken="{{ __('This address is taken; choose another.') }}" data-short="{{ __('The address starts with a letter and has 3 to 40 small letters, digits or dashes.') }}">
                            <span class="input-group-text">.{{ config('tenancy.base_domain') }}</span>
                        </div>
                        @error('slug')<div class="invalid-feedback d-block" data-slug-error>{{ $message }}</div>@enderror
                        {{-- filled as he types: free or taken, and the full address he will get --}}
                        <div class="site-slug-state" id="slugState" role="status" aria-live="polite" hidden></div>
                        <div class="form-text" id="slugHelp">{{ __('Write the name of your company in small English letters, without spaces. Example: for "Habib Mudasir company" write habibmudasir. Your staff open the system at this address.') }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="licence_no">{{ __('Business licence number') }}</label>
                        <input type="text" class="form-control" id="licence_no" name="licence_no" value="{{ old('licence_no') }}" maxlength="60" dir="ltr">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="province">{{ __('Province') }}</label>
                        <input type="text" class="form-control" id="province" name="province" value="{{ old('province') }}" maxlength="100">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="branches">{{ __('Branches besides the main one') }}</label>
                        <input type="text" inputmode="numeric" dir="ltr" class="form-control @error('branches') is-invalid @enderror" id="branches" name="branches" value="{{ old('branches', 0) }}" autocomplete="off">
                        @error('branches')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h2 class="site-form-head">{{ __('The owner') }}</h2>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="owner_name">{{ __('Full name') }} <span class="req">*</span></label>
                        <input type="text" class="form-control @error('owner_name') is-invalid @enderror" id="owner_name" name="owner_name" value="{{ old('owner_name') }}" maxlength="150" required autocomplete="name">
                        @error('owner_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="owner_phone">{{ __('Phone') }} <span class="req">*</span></label>
                        <input type="tel" class="form-control @error('owner_phone') is-invalid @enderror" id="owner_phone" name="owner_phone" value="{{ old('owner_phone') }}" maxlength="40" required dir="ltr" autocomplete="tel">
                        @error('owner_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="owner_email">{{ __('Email') }} <span class="req">*</span></label>
                        <input type="email" class="form-control @error('owner_email') is-invalid @enderror" id="owner_email" name="owner_email" value="{{ old('owner_email') }}" maxlength="190" required dir="ltr" autocomplete="email" aria-describedby="emailHelp">
                        @error('owner_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" id="emailHelp">{{ __('You sign in with this email and the password below.') }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="password">{{ __('Password') }} <span class="req">*</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" minlength="8" required autocomplete="new-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="password_confirmation">{{ __('Password again') }} <span class="req">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" required autocomplete="new-password">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">{{ __('Anything we should know') }}</label>
                        <textarea class="form-control" id="message" name="message" rows="3" maxlength="1000">{{ old('message') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex flex-wrap gap-3 justify-content-between align-items-center">
                <span class="small text-muted">{{ __('Main branch :first the first year, then :renewal a year.', ['first' => '$'.($prices['main_first'] + 0), 'renewal' => '$'.($prices['main_renewal'] + 0)]) }}</span>
                <button type="submit" class="btn btn-primary btn-lg">{{ __('Send the request') }}</button>
            </div>
        </form>
    </div>
</section>
{{-- the address: no spaces or capital letters as he types, taken from the name while he has not written one, and checked at once --}}
<script>
(function () {
    var slug = document.getElementById('slug'), name = document.getElementById('name'), state = document.getElementById('slugState');
    if (!slug || !state) return;
    var own = slug.value !== '', timer = null, last = 0, domain = @json('.'.config('tenancy.base_domain'));
    var clean = function (v) { return v.toLowerCase().replace(/[^a-z0-9-]+/g, '').replace(/^[^a-z]+/, '').slice(0, 40); };
    var show = function (kind, text) {
        state.hidden = !text; state.className = 'site-slug-state' + (kind ? ' is-' + kind : ''); state.textContent = text || '';
        slug.classList.toggle('is-valid', kind === 'ok'); slug.classList.toggle('is-invalid', kind === 'bad');
        var old = document.querySelector('[data-slug-error]'); if (old) old.remove();
    };
    var check = function () {
        var v = slug.value, n = ++last;
        clearTimeout(timer);
        if (v === '') { show('', ''); return; }
        if (!/^[a-z][a-z0-9-]{2,39}$/.test(v)) { show('bad', slug.getAttribute('data-short')); return; }
        show('', v + domain + ' …');
        timer = setTimeout(function () {
            fetch(slug.getAttribute('data-check') + '?address=' + encodeURIComponent(v), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (d) {
                    if (n !== last || !d) { if (n === last) show('', ''); return; }
                    show(d.free ? 'ok' : 'bad', d.free ? slug.getAttribute('data-free') + ' ' + v + domain : slug.getAttribute('data-taken'));
                }).catch(function () { if (n === last) show('', ''); });
        }, 350);
    };
    slug.addEventListener('input', function () {
        var v = clean(slug.value);
        if (v !== slug.value) slug.value = v;
        own = v !== '';
        check();
    });
    if (name) name.addEventListener('input', function () { if (!own) { slug.value = clean(name.value); check(); } });
    if (slug.value) check();
})();
</script>
@endsection
