<form id="logout-form" action="{{ route('logout') }}" method="POST">
    @csrf
</form>

<script>
    document.getElementById('logout-form').submit();
</script>

<style>
    .uikit-advanced-app-template-header {
        color: transparent !important;
    }
</style>

<x-authentication-card>
    <x-slot name="logo">
    </x-slot>
    <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:20px; background:#FFFFFF;">
        <div style="width:32px; height:32px; border:3px solid #F3F4F6; border-top-color:#818CF8; border-radius:50%; animation:logoutSpin 0.8s linear infinite; margin-bottom:16px;"></div>
        <div style="font-size:16px; font-weight:600; color:#1F2937; margin-bottom:6px;">{{ __('Logging you out...') }}</div>
        <div style="font-size:13px; color:#1F2937; opacity:0.65;">{{ __('Please wait while we securely end your session.') }}</div>
    </div>
    
    <style>
        @keyframes logoutSpin {
            to { transform:rotate(360deg); }
        }
    </style>

</x-authentication-card>
