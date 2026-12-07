@extends('layouts.app')

@section('title', 'Settings')
@section('heading', 'Settings')
@section('subheading', 'Profile, appearance and reminders')

@section('content')
    <div class="page-head">
        <div>
            <h2>Make it yours</h2>
            <p class="lede">Your tasks, categories and tags are private to this account.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" class="stack" style="gap:16px;max-width:720px">
        @csrf
        @method('PATCH')

        <section class="card">
            <div class="card-head"><h3>Profile</h3></div>
            <div class="form-grid">
                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="80">
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h3>Appearance</h3></div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <label class="stat" style="cursor:pointer;padding:14px">
                    <span style="display:flex;align-items:center;gap:8px;font-weight:600">
                        <input type="radio" name="theme" value="light" @checked($user->theme !== 'dark') style="accent-color:var(--accent)">
                        Light
                    </span>
                    <span class="stat-foot" style="margin-top:6px">Warm paper, marigold sidebar.</span>
                </label>
                <label class="stat" style="cursor:pointer;padding:14px">
                    <span style="display:flex;align-items:center;gap:8px;font-weight:600">
                        <input type="radio" name="theme" value="dark" @checked($user->theme === 'dark') style="accent-color:var(--accent)">
                        Dark
                    </span>
                    <span class="stat-foot" style="margin-top:6px">Low light, same accent.</span>
                </label>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h3>Reminders</h3></div>
            <label class="check">
                <input type="checkbox" name="reminders_enabled" value="1" @checked($user->reminders_enabled)>
                Show due reminders in the notification bell
            </label>
            <p class="hint" style="margin-top:8px">
                Reminders are collected every minute by the scheduler. Run <code>php artisan schedule:work</code> while developing.
            </p>
        </section>

        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="submit" class="btn btn-primary">Save settings</button>
            <a href="{{ route('export.excel') }}" class="btn">Download my tasks (.xlsx)</a>
            <a href="{{ route('export.pdf') }}" class="btn">Download PDF</a>
        </div>
    </form>
@endsection
