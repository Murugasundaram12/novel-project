<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Contact Us' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1; max-width: 820px; margin: 0 auto; width: 100%;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.75), rgba(15,23,42,0.88)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 1.75rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Contact Us</h1>
        <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">Send us your questions, feedback, or support inquiries.</p>
      </section>

      @if (session('success'))
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(16,185,129,0.16); border: 1px solid rgba(16,185,129,0.4); color: #6ee7b7;">
          {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">
          {{ session('error') }}
        </div>
      @endif

      @if ($errors->any())
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">
          <ul style="margin: 0; padding-left: 1.2rem;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <section style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 18px; padding: 1.75rem;">
        <form action="{{ route('contact.store') }}" method="POST" style="display: grid; gap: 1rem;">
          @csrf

          {{-- Honeypot field hidden from normal users --}}
          <div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
          </div>

          <div>
            <label for="name" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Name <span style="color: #fca5a5;">*</span></label>
            <x-field-error field="name" />
            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Your name" class="nav-search-field" style="width: 100%;">
          </div>

          <div>
            <label for="email" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Email <span style="color: #fca5a5;">*</span></label>
            <x-field-error field="email" />
            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255" placeholder="you@example.com" class="nav-search-field" style="width: 100%;">
          </div>

          <div>
            <label for="subject" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Subject (Optional)</label>
            <x-field-error field="subject" />
            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" maxlength="150" placeholder="What is this regarding?" class="nav-search-field" style="width: 100%;">
          </div>

          <div>
            <label for="message" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.4rem;">Message <span style="color: #fca5a5;">*</span></label>
            <x-field-error field="message" />
            <textarea id="message" name="message" rows="5" required minlength="10" maxlength="5000" placeholder="Write your message..." class="nav-search-field" style="width: 100%;">{{ old('message') }}</textarea>
          </div>

          <div>
            <button type="submit" class="action-btn btn-primary">Send Message</button>
          </div>
        </form>
      </section>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
