@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.users.editTitle" :show-title="false" :parents="[['label' => 'tps.users.title', 'url' => route('admin.users.index')]]" />

    <div class="mx-auto max-w-3xl">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="mb-6">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.users.editTitle') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.users.editSubtitle') }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $managedUser) }}">
                @csrf
                @method('PUT')
                @include('pages.admin.users._form', [
                    'managedUser' => $managedUser,
                    'roles' => $roles,
                    'submitLabel' => 'tps.common.saveChanges',
                ])
            </form>
        </div>
    </div>
@endsection
