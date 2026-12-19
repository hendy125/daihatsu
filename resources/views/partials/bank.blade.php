<aside class="bank">
    <h2>{{ content('bank_heading') }}</h2>
    <p class="account">{{ content('bank_name') }} <strong>{{ content('bank_number') }}</strong></p>
    <p>a.n. <strong>{{ content('bank_holder') }}</strong></p>
    <p class="small">{{ content('bank_note') }}</p>
    <button type="button" class="btn btn-outline" data-copy="{{ content('bank_number') }}">Salin nomor rekening</button>
</aside>
