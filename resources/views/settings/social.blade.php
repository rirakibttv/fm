@extends('layouts.panel')
@section('title', 'Social Media')
@section('content')
<section class="heading"><div><p class="eyebrow">Online channels</p><h1>Social Media</h1><p>Add the company profile links for social networks.</p></div></section>
<div class="card form-card">
    <form method="post" action="{{ route('social-media-settings.update') }}">
        @csrf @method('put')
        <div class="fields">
            <div class="field full"><label for="facebook_url">Facebook URL</label><input id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $settings->facebook_url) }}" maxlength="2048" placeholder="https://facebook.com/..."></div>
            <div class="field full"><label for="youtube_url">YouTube URL</label><input id="youtube_url" name="youtube_url" type="url" value="{{ old('youtube_url', $settings->youtube_url) }}" maxlength="2048" placeholder="https://youtube.com/..."></div>
            <div class="field full"><label for="instagram_url">Instagram URL</label><input id="instagram_url" name="instagram_url" type="url" value="{{ old('instagram_url', $settings->instagram_url) }}" maxlength="2048" placeholder="https://instagram.com/..."></div>
            <div class="field full"><label for="linkedin_url">LinkedIn URL</label><input id="linkedin_url" name="linkedin_url" type="url" value="{{ old('linkedin_url', $settings->linkedin_url) }}" maxlength="2048" placeholder="https://linkedin.com/..."></div>
        </div>
        <div class="form-actions"><button class="button" type="submit">Save Social Media</button></div>
    </form>
</div>
@endsection
