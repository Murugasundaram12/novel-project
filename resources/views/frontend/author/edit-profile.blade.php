<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Edit My Profile' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1; max-width: 820px; width: 100%; margin: 0 auto;">
      <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        <div>
          <h1 style="font-size: 1.75rem; font-weight: 800; color: var(--text-main); margin: 0;">Edit My Profile</h1>
          <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.3rem;">Update your writer photo, phone number, bio, and social links.</p>
        </div>
        <a href="{{ $user->profile_url }}" class="action-btn" style="text-decoration: none;">
          <i data-lucide="user" style="width: 15px; height: 15px;"></i> View Public Profile
        </a>
      </div>

      @if (session('success'))
        <div style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.4); color: #6ee7b7; border-radius: 12px; padding: 0.9rem 1.15rem; margin-bottom: 1.25rem; font-size: 0.9rem;">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div style="background: rgba(244, 63, 94, 0.14); border: 1px solid rgba(244, 63, 94, 0.4); color: #fda4af; border-radius: 12px; padding: 0.9rem 1.15rem; margin-bottom: 1.25rem; font-size: 0.88rem;">
          <ul style="margin: 0; padding-left: 1.2rem;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('profile.self.update') }}" method="POST" enctype="multipart/form-data"
            style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.75rem; backdrop-filter: blur(16px); box-shadow: var(--glass-shadow); display: flex; flex-direction: column; gap: 1.15rem;">
        @csrf
        @method('PUT')

        <div style="display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; padding-bottom: 1rem; border-bottom: 1px solid var(--border-glass);">
          <img src="{{ $user->avatar_url }}" alt="{{ $user->author_name }}"
               style="width: 76px; height: 76px; border-radius: 12px; object-fit: cover; border: 1px solid var(--border-glow);">
          <div style="flex: 1; min-width: 220px;">
            <label for="avatar" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Profile Photo</label>
            <x-field-error field="avatar" />
            <input id="avatar" type="file" name="avatar" accept="image/*" style="color: var(--text-muted); font-size: 0.85rem;">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
          <div>
            <label for="name" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Display Name *</label>
            <x-field-error field="name" />
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="nav-search-field" style="width: 100%;">
          </div>
          <div>
            <label for="phone" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Phone Number</label>
            <x-field-error field="phone" />
            <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" placeholder="+91 98765 43210" class="nav-search-field" style="width: 100%;">
          </div>
        </div>

        <div>
          <label for="about_me" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Bio / About Me</label>
          <x-field-error field="about_me" />
          <textarea id="about_me" name="about_me" rows="3" maxlength="1000" class="nav-search-field" style="width: 100%; resize: vertical;">{{ old('about_me', $user->about_me) }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
          <div>
            <label for="facebook_url" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">Facebook URL</label>
            <x-field-error field="facebook_url" />
            <input id="facebook_url" type="url" name="facebook_url" value="{{ old('facebook_url', $user->facebook_url) }}" class="nav-search-field" style="width: 100%;">
          </div>
          <div>
            <label for="twitter_url" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">Twitter URL</label>
            <x-field-error field="twitter_url" />
            <input id="twitter_url" type="url" name="twitter_url" value="{{ old('twitter_url', $user->twitter_url) }}" class="nav-search-field" style="width: 100%;">
          </div>
          <div>
            <label for="instagram_url" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">Instagram URL</label>
            <x-field-error field="instagram_url" />
            <input id="instagram_url" type="url" name="instagram_url" value="{{ old('instagram_url', $user->instagram_url) }}" class="nav-search-field" style="width: 100%;">
          </div>
          <div>
            <label for="youtube_url" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">YouTube URL</label>
            <x-field-error field="youtube_url" />
            <input id="youtube_url" type="url" name="youtube_url" value="{{ old('youtube_url', $user->youtube_url) }}" class="nav-search-field" style="width: 100%;">
          </div>
          <div>
            <label for="linkedin_url" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">LinkedIn URL</label>
            <x-field-error field="linkedin_url" />
            <input id="linkedin_url" type="url" name="linkedin_url" value="{{ old('linkedin_url', $user->linkedin_url) }}" class="nav-search-field" style="width: 100%;" placeholder="https://linkedin.com/in/username">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; padding-top: 0.75rem; border-top: 1px solid var(--border-glass);">
          <div>
            <label for="password" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">New Password (Optional)</label>
            <x-field-error field="password" />
            <input id="password" type="password" name="password" minlength="6" class="nav-search-field" style="width: 100%;">
          </div>
          <div>
            <label for="password_confirmation" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">Confirm Password</label>
            <x-field-error field="password_confirmation" />
            <input id="password_confirmation" type="password" name="password_confirmation" minlength="6" class="nav-search-field" style="width: 100%;">
          </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 0.5rem;">
          <button type="submit" class="action-btn btn-primary" style="padding: 0.7rem 1.5rem;">
            <i data-lucide="save" style="width: 16px; height: 16px;"></i> Save Profile
          </button>
        </div>
      </form>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (window.lucide) lucide.createIcons();</script>
</body>
</html>
