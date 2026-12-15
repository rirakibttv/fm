@extends('layouts.panel')
@section('title', 'Site Settings')
@section('content')
<section class="heading"><div><p class="eyebrow">Company profile</p><h1>Site Settings</h1><p>Manage the company details shown on public employee profiles.</p></div></section>
<div class="card form-card">
    <form method="post" action="{{ route('site-settings.update') }}" enctype="multipart/form-data">
        @csrf @method('put')
        <div class="fields">
            <div class="field full"><label for="logo">Company logo</label><input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp"><small>PNG, JPG, or WebP, up to 5 MB. A square or horizontal logo works best.</small>@if ($settings->logo_path)<img src="{{ asset('storage/'.$settings->logo_path) }}" alt="Current company logo" style="width:96px;height:96px;object-fit:contain;background:#fff;border-radius:8px;padding:6px">@endif</div>
            <div class="field"><label for="site_name">Company name *</label><input id="site_name" name="site_name" value="{{ old('site_name', $settings->site_name) }}" required maxlength="255"></div>
            <div class="field"><label for="slogan">Company slogan</label><input id="slogan" name="slogan" value="{{ old('slogan', $settings->slogan) }}" maxlength="255"></div>
            <div class="field"><label for="phone">Contact number</label><input id="phone" name="phone" type="tel" value="{{ old('phone', $settings->phone) }}" maxlength="50"></div>
            <div class="field"><label for="email">Contact email</label><input id="email" name="email" type="email" value="{{ old('email', $settings->email) }}" maxlength="255"></div>
            <div class="field full"><label for="address">Company address</label><textarea id="address" name="address" rows="2" maxlength="1000">{{ old('address', $settings->address) }}</textarea></div>
            <div class="field full"><label for="short_description">Short description</label><textarea id="short_description" name="short_description" rows="3" maxlength="1000">{{ old('short_description', $settings->short_description) }}</textarea></div>
        </div>
        <div class="form-actions"><button class="button" type="submit">Save Site Settings</button></div>
    </form>
</div>
@endsection
