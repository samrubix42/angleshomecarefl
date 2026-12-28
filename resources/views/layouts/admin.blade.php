@props(['title' => null])

@php
    $unread = \App\Models\Enquiry::whereNull('read_at')->count();
    $unreadApplications = \App\Models\JobApplication::whereNull('read_at')->count();
    $nav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => '<path d="M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z"/>'],
        ['label' => 'Enquiries', 'route' => 'admin.enquiries.index', 'active' => 'admin.enquiries.*', 'icon' => '<path d="M4 4h16v12H5.2L4 17.2z"/><path d="M8 9h8M8 12h5"/>', 'badge' => $unread],
        ['label' => 'Careers', 'route' => 'admin.careers.index', 'active' => 'admin.careers.*', 'icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/>'],
        ['label' => 'Applications', 'route' => 'admin.applications.index', 'active' => 'admin.applications.*', 'icon' => '<path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>', 'badge' => $unreadApplications],
        ['label' => 'Blog', 'route' => 'admin.blogs.index', 'active' => 'admin.blogs.*', 'icon' => '<path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/>'],
        ['label' => 'Blog categories', 'route' => 'admin.blog-categories.index', 'active' => 'admin.blog-categories.*', 'icon' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>'],
        ['label' => 'Settings', 'route' => 'admin.settings', 'active' => 'admin.settings', 'icon' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>'],
        ['label' => 'Account','route' => 'admin.account', 'active' => 'admin.account', 'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ $title ? $title.' · ' : '' }}Admin · {{ config('site.short_name') }}</title>
        <link rel="icon" href="{{ asset('images/logo.webp') }}" type="image/webp">

        @livewireStyles
        @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    </head>
    <body class="h-full" x-data="{ sidebar: false }">
        {{-- Mobile overlay --}}
        <div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-slate-900 transition-transform lg:translate-x-0">
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.webp') }}" alt="" class="h-9 w-auto" width="68" height="36">
                    <span class="text-sm font-semibold text-white">Admin Panel</span>
                </a>
                <button type="button" @click="sidebar = false" class="rounded-md p-1 text-slate-400 hover:text-white lg:hidden" aria-label="Close menu">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 p-3" aria-label="Admin">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}" wire:navigate wire:key="nav-{{ $item['route'] }}" class="adm-nav-link" @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                        <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="rounded-full bg-brand-500 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-3">
                <a href="{{ route('home') }}" target="_blank" class="adm-nav-link">
                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>
                    View website
                </a>
                <div class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2">
                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-white/10 text-xs font-semibold text-white">{{ auth()->user()->initials() }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-white" title="Log out" aria-label="Log out">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 17l5-5-5-5M15 12H3"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="lg:pl-64">
            {{-- Mobile top bar --}}
            <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-4 lg:hidden">
                <button type="button" @click="sidebar = true" class="rounded-md p-1.5 text-slate-600 hover:bg-slate-100" aria-label="Open menu">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <span class="text-sm font-semibold text-slate-900">{{ $title ?? 'Admin' }}</span>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>

        {{-- Confirm modal: $dispatch('confirm', { title, message, confirmText, action }) --}}
        <div x-data="confirmDialog" @confirm.window="ask($event.detail)">
            <dialog x-ref="dialog" @cancel.prevent="cancel()" @click.self="cancel()" aria-labelledby="confirm-title" aria-describedby="confirm-message"
                class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl bg-white p-0 shadow-xl backdrop:bg-slate-900/50 backdrop:backdrop-blur-[2px]">
                <div class="flex gap-4 p-6">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-red-50 text-red-600">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                    </span>
                    <div class="min-w-0 pt-1">
                        <h2 id="confirm-title" class="text-base font-semibold text-slate-900" x-text="title"></h2>
                        <p id="confirm-message" class="mt-1.5 text-sm leading-6 text-slate-500" x-text="message"></p>
                    </div>
                </div>
                <div class="flex justify-end gap-2 rounded-b-xl border-t border-slate-100 bg-slate-50 px-6 py-3">
                    <button type="button" x-ref="cancel" @click="cancel()" :disabled="busy" class="adm-btn-secondary">Cancel</button>
                    <button type="button" @click="confirm()" :disabled="busy" class="adm-btn bg-red-600 text-white shadow-xs hover:bg-red-500 focus-visible:ring-red-500/30">
                        <svg x-show="busy" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span x-text="confirmText"></span>
                    </button>
                </div>
            </dialog>
        </div>

        {{-- Toasts: $this->dispatch('notify', message: '...') --}}
        <div x-data="{
                toasts: [],
                add(message) {
                    const id = Date.now() + Math.random();
                    this.toasts.push({ id, message });
                    setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3500);
                },
            }"
            x-init="@if (session('notify')) add(@js(session('notify'))) @endif"
            @notify.window="add($event.detail.message)"
            class="pointer-events-none fixed right-4 bottom-4 z-50 flex flex-col items-end gap-2" aria-live="polite">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-transition class="pointer-events-auto flex items-center gap-2.5 rounded-lg bg-slate-900 px-4 py-3 text-sm text-white shadow-lg">
                    <svg class="size-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
                    <span x-text="toast.message"></span>
                </div>
            </template>
        </div>

        @livewireScriptConfig
    </body>
</html>
