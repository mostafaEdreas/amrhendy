@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif





<form class="contact-form d-grid gap-3" method="post" action="{{ Path::AppUrl('save-contact-us') }}">
    @csrf
    <input type="hidden" name="recaptcha_token" id="recaptcha_token">
    <div>
        <input type="text" id="username" class="form-control rounded-3" placeholder="@lang('website.name')" name="name"
            required />
    </div>

    <div>
        <input type="email" id="email" class="form-control rounded-3" placeholder="@lang('website.email')"
            name="email" required />
    </div>

    <div>
        <input type="tel" id="phone" class="form-control rounded-3" placeholder="@lang('website.phone')"
            name="phone" />
    </div>

    <div>
        <textarea id="message" class="form-control rounded-3" rows="6" placeholder="@lang('website.your_message')" name="message"></textarea>
    </div>

    <button type="submit" class="btn-send px-4 py-3 rounded-3 mt-3 fw-semibold">
        <span class="btn-content">@lang('website.Send message')
            <span><i class="fas fa-paper-plane ms-2"></i></span>
        </span>
    </button>
</form>
<!-- <======================= EndContactForm =========================> -->
@if (config('captcha.sitekey') && config('captcha.sitekey') !== 'Key')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('captcha.sitekey') }}"></script>

    <script>
        grecaptcha.ready(function() {
            grecaptcha.execute('{{ config('captcha.sitekey') }}', {
                action: 'contact'
            }).then(function(token) {
                document.getElementById('recaptcha_token').value = token;
            }).catch(function(error) {
                console.warn('reCAPTCHA error:', error);
            });
        });
    </script>
@else
    <script>
        console.warn('reCAPTCHA is not configured properly');
    </script>
@endif
