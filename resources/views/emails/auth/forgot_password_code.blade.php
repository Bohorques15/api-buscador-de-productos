<x-mail::message>
<x-mail::subcopy @class(['text-center'])>
Código de verificación
</x-mail::subcopy>

<x-mail::button url="javascript:void(0)" color="success validationCodeButton" class="validationCodeButton" @class(['validationCodeButton'])>
{{ $validationCode->code }}
</x-mail::button>

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>
